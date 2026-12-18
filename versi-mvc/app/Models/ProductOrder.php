<?php
/**
 * Model ProductOrder
 * Mengelola transaksi pesanan pakaian siap pakai pada `product_orders` dan `product_order_items`.
 */

namespace App\Models;

use App\Core\Model;

class ProductOrder extends Model
{
    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM product_orders WHERE status = :status");
        $stmt->execute([':status' => $status]);
        return (int)$stmt->fetchColumn();
    }

    public function getTotalPaidRevenue(): float
    {
        return (float)$this->db->query("SELECT COALESCE(SUM(total_amount), 0) FROM product_orders WHERE payment_status = 'paid'")->fetchColumn();
    }

    public function getRecent(int $limit = 5): array
    {
        $stmt = $this->db->prepare("SELECT * FROM product_orders ORDER BY id DESC LIMIT :lim");
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAll(string $statusFilter = 'all'): array
    {
        $sql    = "SELECT * FROM product_orders";
        $params = [];

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $sql .= " WHERE status = :status";
            $params[':status'] = $statusFilter;
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM product_orders WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByOrderNumber(string $orderNumber): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM product_orders WHERE order_number = :num LIMIT 1");
        $stmt->execute([':num' => $orderNumber]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getItems(int $orderId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM product_order_items WHERE product_order_id = :oid");
        $stmt->execute([':oid' => $orderId]);
        return $stmt->fetchAll();
    }

    /**
     * Membuat pesanan beserta itemnya secara atomik sambil memvalidasi stok & harga terbaru dari DB.
     *
     * @throws \RuntimeException jika produk tidak aktif atau stok tidak mencukupi.
     */
    public function createWithItems(array $orderData, array $cartItems): string
    {
        try {
            $this->db->beginTransaction();

            $lockProductStmt = $this->db->prepare("
                SELECT id, name, price, stock, is_active
                FROM products
                WHERE id = :id
                FOR UPDATE
            ");

            $verifiedItems = [];
            $totalAmount   = 0.0;

            foreach ($cartItems as $cItem) {
                $prodId = (int)$cItem['id'];
                $qty    = max(1, (int)$cItem['quantity']);

                $lockProductStmt->execute([':id' => $prodId]);
                $freshProduct = $lockProductStmt->fetch();

                if (!$freshProduct || (int)$freshProduct['is_active'] !== 1) {
                    throw new \RuntimeException("Produk \"{$cItem['name']}\" sudah tidak tersedia.");
                }
                if ((int)$freshProduct['stock'] < $qty) {
                    throw new \RuntimeException("Stok produk \"{$freshProduct['name']}\" tersisa {$freshProduct['stock']} item.");
                }

                $unitPrice    = (float)$freshProduct['price'];
                $itemSubtotal = $unitPrice * $qty;
                $totalAmount += $itemSubtotal;

                $verifiedItems[] = [
                    'product_id'   => $prodId,
                    'product_name' => $freshProduct['name'],
                    'quantity'     => $qty,
                    'unit_price'   => $unitPrice,
                    'subtotal'     => $itemSubtotal,
                ];
            }

            $orderNumber = generateOrderNumber('ORD');

            $orderStmt = $this->db->prepare("
                INSERT INTO product_orders (
                    order_number,
                    customer_name,
                    customer_phone,
                    customer_address,
                    notes,
                    total_amount,
                    payment_method,
                    payment_terms,
                    amount_paid,
                    payment_status,
                    status
                ) VALUES (
                    :order_num,
                    :name,
                    :phone,
                    :addr,
                    :notes,
                    :total,
                    :pay_method,
                    'full_payment',
                    0.00,
                    'unpaid',
                    'pending'
                )
            ");

            $orderStmt->execute([
                ':order_num'  => $orderNumber,
                ':name'       => $orderData['customer_name'],
                ':phone'      => $orderData['customer_phone'],
                ':addr'       => $orderData['customer_address'],
                ':notes'      => $orderData['notes'],
                ':total'      => $totalAmount,
                ':pay_method' => $orderData['payment_method'],
            ]);

            $orderId = (int)$this->db->lastInsertId();

            $itemStmt = $this->db->prepare("
                INSERT INTO product_order_items (
                    product_order_id,
                    product_id,
                    product_name,
                    quantity,
                    unit_price,
                    subtotal,
                    size
                ) VALUES (
                    :order_id,
                    :prod_id,
                    :prod_name,
                    :qty,
                    :price,
                    :subtotal,
                    'All Size'
                )
            ");

            $stockStmt = $this->db->prepare("
                UPDATE products
                SET stock = stock - :qty
                WHERE id = :id
            ");

            foreach ($verifiedItems as $vItem) {
                $itemStmt->execute([
                    ':order_id'  => $orderId,
                    ':prod_id'   => $vItem['product_id'],
                    ':prod_name' => $vItem['product_name'],
                    ':qty'       => $vItem['quantity'],
                    ':price'     => $vItem['unit_price'],
                    ':subtotal'  => $vItem['subtotal'],
                ]);

                $stockStmt->execute([
                    ':qty' => $vItem['quantity'],
                    ':id'  => $vItem['product_id'],
                ]);
            }

            $this->db->commit();
            return $orderNumber;
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status, string $paymentStatus, ?int $adminId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE product_orders
            SET status = :s, payment_status = :p, admin_id = :aid
            WHERE id = :id
        ");
        return $stmt->execute([
            ':s'   => $status,
            ':p'   => $paymentStatus,
            ':aid' => $adminId,
            ':id'  => $id,
        ]);
    }
}

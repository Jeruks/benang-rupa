<?php
/**
 * Model ServiceOrder
 * Mengelola permintaan jasa jahit (`service_orders`) dan detail EAV (`service_order_details`).
 */

namespace App\Models;

use App\Core\Model;

class ServiceOrder extends Model
{
    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM service_orders WHERE status = :status");
        $stmt->execute([':status' => $status]);
        return (int)$stmt->fetchColumn();
    }

    public function getRecentWithService(int $limit = 5): array
    {
        $stmt = $this->db->prepare("
            SELECT so.*, s.name AS service_name
            FROM service_orders so
            LEFT JOIN services s ON so.service_id = s.id
            ORDER BY so.id DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllWithService(string $statusFilter = 'all'): array
    {
        $sql = "
            SELECT so.*, s.name AS service_name
            FROM service_orders so
            LEFT JOIN services s ON so.service_id = s.id
        ";
        $params = [];

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $sql .= " WHERE so.status = :status";
            $params[':status'] = $statusFilter;
        }

        $sql .= " ORDER BY so.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findByIdWithService(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT so.*, s.name AS service_name, s.slug AS service_slug
            FROM service_orders so
            LEFT JOIN services s ON so.service_id = s.id
            WHERE so.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByOrderNumberWithService(string $orderNumber): ?array
    {
        $stmt = $this->db->prepare("
            SELECT so.*, s.name AS service_name, s.slug AS service_slug
            FROM service_orders so
            LEFT JOIN services s ON so.service_id = s.id
            WHERE so.order_number = :num
            LIMIT 1
        ");
        $stmt->execute([':num' => $orderNumber]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getDetails(int $orderId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM service_order_details WHERE service_order_id = :oid");
        $stmt->execute([':oid' => $orderId]);
        return $stmt->fetchAll();
    }

    public function createWithDetails(array $orderData, array $details): string
    {
        try {
            $this->db->beginTransaction();

            $orderNumber = generateOrderNumber('SRV');

            $orderStmt = $this->db->prepare("
                INSERT INTO service_orders (
                    order_number,
                    service_id,
                    customer_name,
                    customer_phone,
                    reference_image,
                    notes,
                    payment_status,
                    status
                ) VALUES (
                    :order_num,
                    :service_id,
                    :name,
                    :phone,
                    :ref_img,
                    :notes,
                    'unpaid',
                    'pending'
                )
            ");
            $orderStmt->execute([
                ':order_num'  => $orderNumber,
                ':service_id' => $orderData['service_id'],
                ':name'       => $orderData['customer_name'],
                ':phone'      => $orderData['customer_phone'],
                ':ref_img'    => $orderData['reference_image'],
                ':notes'      => $orderData['notes'],
            ]);

            $orderId = (int)$this->db->lastInsertId();

            $detailStmt = $this->db->prepare("
                INSERT INTO service_order_details (service_order_id, detail_name, detail_value)
                VALUES (:oid, :dname, :dval)
            ");
            foreach ($details as $dName => $dVal) {
                if ($dVal !== '') {
                    $detailStmt->execute([
                        ':oid'   => $orderId,
                        ':dname' => $dName,
                        ':dval'  => $dVal,
                    ]);
                }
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

    public function updateQuoteAndStatus(
        int $id,
        string $status,
        ?float $quotedPrice,
        string $paymentStatus,
        ?int $adminId
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE service_orders
            SET status = :s,
                quoted_price = :qp,
                payment_status = :ps,
                admin_id = :aid
            WHERE id = :id
        ");
        return $stmt->execute([
            ':s'   => $status,
            ':qp'  => $quotedPrice,
            ':ps'  => $paymentStatus,
            ':aid' => $adminId,
            ':id'  => $id,
        ]);
    }
}

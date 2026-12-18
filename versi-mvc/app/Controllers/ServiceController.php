<?php
/**
 * ServiceController
 * Mengelola halaman pemesanan jasa jahit dinamis (model EAV).
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;
use App\Models\ServiceOrder;

class ServiceController extends Controller
{
    private function resolveSelectedService(array $services, ?string $requestedSlug): array
    {
        $serviceMap = [];
        foreach ($services as $s) {
            $serviceMap[$s['slug']] = $s;
        }

        $selectedSlug = trim((string)($requestedSlug ?? 'potong-pakaian'));
        if (!isset($serviceMap[$selectedSlug])) {
            $first        = reset($services);
            $selectedSlug = $first ? $first['slug'] : 'potong-pakaian';
        }

        return [$selectedSlug, $serviceMap[$selectedSlug] ?? null];
    }

    private function extractConditionalDetails(string $slug, string $clothingType, array $post): array
    {
        $details = ['Jenis Pakaian' => $clothingType];

        $fieldMap = [
            'potong-pakaian' => [
                'shorten_part'   => ['Bagian yang Dipendekkan', ''],
                'shorten_length' => ['Penyesuaian Panjang', ' cm'],
            ],
            'jahit-custom' => [
                'custom_model'    => ['Model / Desain', ''],
                'custom_size'     => ['Ukuran Badan', ''],
                'custom_material' => ['Bahan yang Diinginkan', ''],
                'custom_color'    => ['Warna', ''],
            ],
            'perbaikan-pakaian' => [
                'repair_part' => ['Bagian yang Perlu Diperbaiki', ''],
            ],
            'permak-ukuran' => [
                'alteration_detail' => ['Detail Perubahan Ukuran', ''],
            ],
        ];

        foreach ($fieldMap[$slug] ?? [] as $inputKey => [$label, $suffix]) {
            $val = trim((string)($post[$inputKey] ?? ''));
            if ($val !== '') {
                $details[$label] = $val . $suffix;
            }
        }

        return $details;
    }

    public function index(): void
    {
        $serviceModel = new Service();
        $services     = $serviceModel->getAllActive();
        [$selectedSlug, $currentService] = $this->resolveSelectedService($services, $_GET['service'] ?? null);

        $this->render('services/index', [
            'pageTitle'            => 'Jasa Jahit & Perbaikan Pakaian',
            'activeNav'            => 'services',
            'services'             => $services,
            'selectedSlug'         => $selectedSlug,
            'currentService'       => $currentService,
            'isSubmitted'          => false,
            'submittedOrderNumber' => '',
            'waUrl'                => '',
            'errors'               => [],
            'formData'             => $_POST,
        ]);
    }

    public function store(): void
    {
        $serviceModel = new Service();
        $services     = $serviceModel->getAllActive();
        [$selectedSlug, $currentService] = $this->resolveSelectedService($services, $_GET['service'] ?? null);

        $this->guardCsrf('services?service=' . urlencode($selectedSlug));

        $serviceId     = (int)($currentService['id'] ?? ($_POST['service_id'] ?? 1));
        $customerName  = trim($_POST['customer_name'] ?? '');
        $customerPhone = trim($_POST['customer_phone'] ?? '');
        $notes         = trim($_POST['notes'] ?? '');
        $clothingType  = trim($_POST['clothing_type'] ?? '');

        $errors = [];
        if ($customerName === '') {
            $errors['customer_name'] = 'Nama lengkap wajib diisi.';
        }
        if ($customerPhone === '') {
            $errors['customer_phone'] = 'Nomor WhatsApp aktif wajib diisi.';
        } elseif (strlen($customerPhone) < 8) {
            $errors['customer_phone'] = 'Format nomor WhatsApp tidak valid.';
        }
        if ($clothingType === '') {
            $errors['clothing_type'] = 'Jenis pakaian wajib dipilih.';
        }

        $referenceImageUrl = null;
        if (isset($_FILES['reference_image']) && $_FILES['reference_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = uploadImageSmart($_FILES['reference_image'], UPLOAD_DIR_SERVICES);
            if ($uploadResult['success']) {
                $referenceImageUrl = $uploadResult['url'] ?? $uploadResult['path'] ?? $uploadResult['filename'] ?? null;
            } else {
                $errors['reference_image'] = $uploadResult['error'];
            }
        }

        $isSubmitted          = false;
        $submittedOrderNumber = '';
        $waUrl                = '';

        if (empty($errors)) {
            try {
                $details           = $this->extractConditionalDetails($selectedSlug, $clothingType, $_POST);
                $serviceOrderModel = new ServiceOrder();
                $orderNumber       = $serviceOrderModel->createWithDetails([
                    'service_id'      => $serviceId,
                    'customer_name'   => $customerName,
                    'customer_phone'  => $customerPhone,
                    'reference_image' => $referenceImageUrl,
                    'notes'           => $notes,
                ], $details);

                $isSubmitted          = true;
                $submittedOrderNumber = $orderNumber;

                $srvTitle = $currentService['name'] ?? 'Jasa Jahit';
                $waMsg    = "Halo Admin " . APP_NAME . ", saya ingin konsultasi/memesan layanan jahit:\n\n"
                    . "📋 *NO. PERMINTAAN:* {$orderNumber}\n"
                    . "✂️ *LAYANAN:* {$srvTitle}\n"
                    . "👤 *NAMA:* {$customerName}\n"
                    . "📱 *NO. HP / WA:* {$customerPhone}\n\n"
                    . "📌 *RINCIAN KEBUTUHAN:*\n";

                foreach ($details as $k => $v) {
                    $waMsg .= "• {$k}: {$v}\n";
                }
                if ($notes !== '') {
                    $waMsg .= "📝 *CATATAN:* {$notes}\n";
                }
                if (!empty($referenceImageUrl)) {
                    $waMsg .= "🖼️ *FOTO REFERENSI:* " . getImageUrl($referenceImageUrl, 'services') . "\n";
                }
                $waMsg .= "\nMohon estimasi biaya dan waktu pengerjaannya. Terima kasih!";

                $waUrl = generateWhatsAppUrl($waMsg);
            } catch (\Throwable $e) {
                $errors['general'] = 'Gagal menyimpan permintaan jahit: ' . $e->getMessage();
            }
        }

        $this->render('services/index', [
            'pageTitle'            => 'Jasa Jahit & Perbaikan Pakaian',
            'activeNav'            => 'services',
            'services'             => $services,
            'selectedSlug'         => $selectedSlug,
            'currentService'       => $currentService,
            'isSubmitted'          => $isSubmitted,
            'submittedOrderNumber' => $submittedOrderNumber,
            'waUrl'                => $waUrl,
            'errors'               => $errors,
            'formData'             => $_POST,
        ]);
    }
}

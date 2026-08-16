<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\RoomType;
use Core\Middleware;

class AdminRoomController
{
    private RoomType $roomType;

    public function __construct()
    {
        Middleware::admin();

        $this->roomType = new RoomType();
    }

    public function index(): void
    {
        $rooms = $this->roomType->allForAdmin();

        require __DIR__ . '/../Views/admin/rooms/index.php';
    }

    public function create(): void
    {
        require __DIR__ . '/../Views/admin/rooms/create.php';
    }

    public function store(): void
    {
        $data = $this->validatedInput();

        if ($data === null) {
            header('Location: ' . BASE_URL . '/admin/rooms/create');
            exit;
        }

        $imageName = $this->handleUpload('image');

        if (!$imageName) {
            $_SESSION['errors'] = ['Please upload a valid main image (jpg, jpeg, png, or webp, under 4MB).'];
            header('Location: ' . BASE_URL . '/admin/rooms/create');
            exit;
        }

        $data['image_main'] = $imageName;

        $roomTypeId = $this->roomType->create($data);

        // Any extra gallery images are optional
        if (!empty($_FILES['gallery']['name'][0])) {
            foreach ($_FILES['gallery']['tmp_name'] as $i => $tmpName) {
                $galleryName = $this->handleUploadedFile($tmpName, $_FILES['gallery']['name'][$i]);
                if ($galleryName) {
                    $this->roomType->addGalleryImage($roomTypeId, $galleryName);
                }
            }
        }

        $_SESSION['success'] = ['Room type added successfully.'];

        header('Location: ' . BASE_URL . '/admin/rooms');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $room = $this->roomType->findById($id);

        if (!$room) {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            return;
        }

        require __DIR__ . '/../Views/admin/rooms/edit.php';
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        $data = $this->validatedInput();

        if ($data === null) {
            header('Location: ' . BASE_URL . '/admin/rooms/edit?id=' . $id);
            exit;
        }

        $this->roomType->update($id, $data);

        if (!empty($_FILES['image']['name'])) {
            $imageName = $this->handleUpload('image');
            if ($imageName) {
                $this->roomType->updateImage($id, $imageName);
            }
        }

        $_SESSION['success'] = ['Room type updated successfully.'];

        header('Location: ' . BASE_URL . '/admin/rooms');
        exit;
    }

    public function toggleStatus(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $status = $_GET['status'] ?? 'active';

        if (in_array($status, ['active', 'hidden'], true)) {
            $this->roomType->toggleStatus($id, $status);
        }

        header('Location: ' . BASE_URL . '/admin/rooms');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        $this->roomType->delete($id);

        $_SESSION['success'] = ['Room type deleted.'];

        header('Location: ' . BASE_URL . '/admin/rooms');
        exit;
    }

    private function validatedInput(): ?array
    {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = $_POST['price_per_night'] ?? '';
        $capacity = (int) ($_POST['capacity'] ?? 0);
        $size = $_POST['size_sqm'] ?? null;
        $totalRooms = (int) ($_POST['total_rooms'] ?? 0);
        $amenities = trim($_POST['amenities'] ?? '');

        if ($name === '' || !is_numeric($price) || $capacity < 1 || $totalRooms < 1) {
            $_SESSION['errors'] = ['Please fill in all required fields correctly.'];
            return null;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-'));

        return [
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'price_per_night' => (float) $price,
            'capacity' => $capacity,
            'size_sqm' => $size !== '' ? (int) $size : null,
            'total_rooms' => $totalRooms,
            'amenities' => $amenities
        ];
    }

    /**
     * Validates and moves an uploaded file from $_FILES[$fieldName] into
     * the public images folder, returning the new filename on success.
     */
    private function handleUpload(string $fieldName): ?string
    {
        if (empty($_FILES[$fieldName]['tmp_name'])) {
            return null;
        }

        return $this->handleUploadedFile(
            $_FILES[$fieldName]['tmp_name'],
            $_FILES[$fieldName]['name']
        );
    }

    private function handleUploadedFile(string $tmpName, string $originalName): ?string
    {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed, true)) {
            return null;
        }

        if (filesize($tmpName) > 4 * 1024 * 1024) {
            return null;
        }

        // Verify this is actually an image, not just a file renamed
        // to look like one (a classic file-upload security check).
        if (getimagesize($tmpName) === false) {
            return null;
        }

        $newName = 'room-' . bin2hex(random_bytes(8)) . '.' . $extension;

        $destination = __DIR__ . '/../../public/assets/images/uploads/' . $newName;

        if (!is_dir(dirname($destination))) {
            mkdir(dirname($destination), 0755, true);
        }

        if (!move_uploaded_file($tmpName, $destination)) {
            return null;
        }

        return 'uploads/' . $newName;
    }
}

<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$page_title = 'Thú cưng';
$admin_page = 'pets';
$pets = get_pets();

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <div>
        <h1>Thú cưng</h1>
        <p><?= e(count($pets)) ?> thú cưng</p>
    </div>
    <a class="button button--primary button--medium" href="pet-form.php">Thêm thú cưng</a>
</div>

<section class="admin-panel" aria-label="Danh sách thú cưng">
    <input class="input admin-search" type="search" placeholder="Tìm thú cưng" aria-label="Tìm thú cưng" data-table-search="pets-table">
    <table class="admin-table" id="pets-table">
        <thead>
            <tr>
                <th scope="col">Thú cưng</th>
                <th scope="col">Giới tính</th>
                <th scope="col">Tuổi</th>
                <th class="admin-table__number" scope="col">Giá</th>
                <th scope="col">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pets as $pet): ?>
                <tr>
                    <td data-label="Thú cưng">
                        <div class="admin-item">
                            <img class="admin-thumb" src="../<?= e(image_url('pets', $pet['image'])) ?>" width="48" height="48" alt="" loading="lazy">
                            <strong><?= e($pet['code'] . ' - ' . $pet['name']) ?></strong>
                        </div>
                    </td>
                    <td data-label="Giới tính"><?= e(PET_GENDERS[$pet['gender']]) ?></td>
                    <td data-label="Tuổi"><?= e($pet['age']) ?></td>
                    <td class="admin-table__number" data-label="Giá"><?= e(format_price($pet['price'])) ?></td>
                    <td data-label="Thao tác">
                        <div class="admin-actions">
                            <a class="admin-link" href="pet-form.php?id=<?= e($pet['id']) ?>" aria-label="Sửa <?= e($pet['name']) ?>">Sửa</a>
                            <button class="admin-link admin-link--danger" type="button" data-delete="<?= e($pet['name']) ?>" aria-label="Xóa <?= e($pet['name']) ?>">Xóa</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="admin-muted" id="pets-table-empty" role="status" hidden>Không tìm thấy thú cưng phù hợp.</p>
</section>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>

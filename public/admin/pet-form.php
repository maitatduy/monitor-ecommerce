<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/queries.php';

require_local_access();

$is_edit = filter_has_var(INPUT_GET, 'id');
$id = get_number('id');

if ($is_edit && $id === null) {
    http_response_code(400);
    exit('Mã thú cưng không hợp lệ.');
}

$pet = $is_edit ? get_pet($id) : [
    'code' => '', 'name' => '', 'category_id' => null, 'gender' => '', 'age' => '', 'price' => '', 'size' => null,
    'color' => null, 'location' => '', 'description' => '', 'image' => null, 'is_vaccinated' => 0, 'is_dewormed' => 0,
    'is_certified' => 0, 'has_microchip' => 0,
];

if ($pet === null) {
    http_response_code(404);
    exit('Không tìm thấy thú cưng.');
}

$page_title = $is_edit ? 'Sửa thú cưng' : 'Thêm thú cưng';
$admin_page = 'pets';
$image_url = '../' . image_url('pets', $pet['image']);
$pet_categories = get_categories('pet');

require __DIR__ . '/../../includes/admin/header.php';
?>
<div class="admin-heading">
    <h1><?= e($page_title) ?></h1>
    <a class="admin-link" href="pets.php">Quay lại danh sách</a>
</div>

<form class="admin-panel admin-form" method="post" enctype="multipart/form-data" data-demo-form>
    <div class="admin-form__grid">
        <div class="field">
            <label for="pet-code">Mã thú cưng</label>
            <input class="input" id="pet-code" name="code" value="<?= e($pet['code']) ?>" maxlength="50" required>
        </div>
        <div class="field">
            <label for="pet-name">Tên thú cưng</label>
            <input class="input" id="pet-name" name="name" value="<?= e($pet['name']) ?>" maxlength="150" required>
        </div>
        <div class="field">
            <label for="pet-category">Danh mục</label>
            <select class="input" id="pet-category" name="category_id">
                <option value="">Không chọn</option>
                <?php foreach ($pet_categories as $category): ?>
                    <option value="<?= e($category['id']) ?>"<?= $category['id'] === $pet['category_id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="pet-gender">Giới tính</label>
            <select class="input" id="pet-gender" name="gender" required>
                <option value="">Chọn giới tính</option>
                <?php foreach (PET_GENDERS as $value => $label): ?>
                    <option value="<?= e($value) ?>"<?= $value === $pet['gender'] ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="pet-age">Tuổi</label>
            <input class="input" id="pet-age" name="age" value="<?= e($pet['age']) ?>" placeholder="Ví dụ: 2 tháng" required>
        </div>
        <div class="field">
            <label for="pet-price">Giá (VND)</label>
            <input class="input" id="pet-price" name="price" type="number" min="0" step="1" value="<?= e($pet['price']) ?>" required>
        </div>
        <div class="field">
            <label for="pet-size">Kích thước</label>
            <select class="input" id="pet-size" name="size">
                <option value="">Chọn kích thước</option>
                <?php foreach (PET_SIZES as $value => $label): ?>
                    <option value="<?= e($value) ?>"<?= $value === $pet['size'] ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="pet-color">Màu lông</label>
            <select class="input" id="pet-color" name="color">
                <option value="">Chọn màu lông</option>
                <?php foreach (PET_COLORS as $value => $color): ?>
                    <option value="<?= e($value) ?>"<?= $value === $pet['color'] ? ' selected' : '' ?>><?= e($color['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field admin-form__full">
            <label for="pet-location">Địa điểm</label>
            <input class="input" id="pet-location" name="location" value="<?= e($pet['location']) ?>">
        </div>
        <fieldset class="admin-form__full">
            <legend>Sức khỏe và giấy tờ</legend>
            <div class="admin-checks">
                <label><input type="checkbox" name="is_vaccinated" value="1"<?= $pet['is_vaccinated'] ? ' checked' : '' ?>> Đã tiêm phòng</label>
                <label><input type="checkbox" name="is_dewormed" value="1"<?= $pet['is_dewormed'] ? ' checked' : '' ?>> Đã tẩy giun</label>
                <label><input type="checkbox" name="is_certified" value="1"<?= $pet['is_certified'] ? ' checked' : '' ?>> Có giấy chứng nhận</label>
                <label><input type="checkbox" name="has_microchip" value="1"<?= $pet['has_microchip'] ? ' checked' : '' ?>> Có microchip</label>
            </div>
        </fieldset>
        <div class="field admin-form__full">
            <label for="pet-description">Thông tin thêm</label>
            <textarea class="input" id="pet-description" name="description"><?= e($pet['description']) ?></textarea>
        </div>
        <div class="field admin-form__full">
            <label for="pet-image">Ảnh</label>
            <div class="admin-image-field">
                <img src="<?= e($image_url) ?>" width="120" height="120" alt="Ảnh xem trước" id="pet-image-preview">
                <input id="pet-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" data-image-input="pet-image-preview">
            </div>
        </div>
    </div>
    <p class="form-message" role="status" hidden>Chức năng lưu đang được phát triển. Dữ liệu chưa được lưu.</p>
    <div class="admin-form__actions">
        <a class="button button--outline button--medium" href="pets.php">Hủy</a>
        <button class="button button--primary button--medium" type="submit">Lưu</button>
    </div>
</form>
<?php require __DIR__ . '/../../includes/admin/footer.php'; ?>

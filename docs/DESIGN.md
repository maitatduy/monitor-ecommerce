# Thiết kế Monito

Nguồn: [Monito trên Figma](https://www.figma.com/design/CBgV4qkAQWSS3Kr5APIvIV/?node-id=8-32)

- File key: `CBgV4qkAQWSS3Kr5APIvIV`
- Các giá trị dưới đây lấy từ biến, style và metadata trong Figma. Spacing, bo góc và trạng thái của từng phần phải đọc từ đúng node khi code, không đoán từ ảnh.

## Trang

| Trang | Desktop (1440px) | Mobile (414px) |
|---|---|---|
| Homepage | `8:32` | `129:1582` |
| Category | `54:2541` | `108:7310` |
| Product detail | `104:2462` | `108:8882` |

Homepage mobile dùng bản `129:1582` (hero cao 623px), không dùng bản `42:235`. Phần StatusBar trong các frame mobile là giao diện điện thoại, không đưa vào website.

Các phần của Homepage desktop:

| Phần | Node |
|---|---|
| Header | `102:1367` |
| Hero | `10:88` |
| Danh sách thú cưng | `98:1021` |
| Banner giữa trang | `31:360` |
| Danh sách sản phẩm | `98:1378` |
| Pet sellers | `78:486` |
| Banner Adoption | `78:487` |
| Pet knowledge | `98:1549` |
| Footer | `102:1465` |

## Component

| Component | Node |
|---|---|
| Button L (cao 48px) | `2:242` |
| Button M (cao 44px) | `24:40` |
| Input | `5:67` |
| Product Card | `98:605` (Pet `98:604`, Product `98:603`) |
| Checkbox / Radio | `5:239` / `6:43` |
| Dropdown / Dropdown Item | `110:10422` / `110:9807` |
| Header (desktop và mobile) | `101:1227` |
| Footer (desktop và mobile) | `102:1259` |

Button có các biến thể Default, Hover, Active, Focus, Disabled và Outline. Trang icon là `1:1302`.

## Màu

```css
:root {
  --color-primary: #003459;
  --color-primary-80: #002a48;
  --color-primary-60: #00528c;
  --color-primary-40: #0078cd;

  --color-secondary: #f7dba7;
  --color-secondary-80: #eec77e;
  --color-secondary-60: #f1d092;
  --color-secondary-40: #fceed5;

  --color-neutral-100: #00171f;
  --color-neutral-80: #242b33;
  --color-neutral-60: #667479;
  --color-neutral-40: #99a2a5;
  --color-neutral-20: #ccd1d2;
  --color-neutral-10: #ebeeef;
  --color-neutral-00: #fdfdfd;

  --color-danger: #ff564f;
  --color-success: #34c759;
  --color-warning: #ff912c;
  --color-info: #00a7e7;

  --shadow-1: 0 4px 28px -2px rgb(0 0 0 / 8%);
}
```

Tên `danger`, `success`, `warning` và `info` được đặt cho dễ dùng. Trong Figma, chúng lần lượt là Pink Red, Green Light, Orange Shine và Blue Sea. Nhãn RGB của Dark Blue trong Figma không khớp với mã hex; dùng biến `#003459`.

## Chữ

Figma dùng SVN-Gilroy, nhưng website dùng **Be Vietnam Pro** với các weight 400, 500, 600 và 700. Giữ cỡ chữ và line-height theo Figma. Vì hai font có độ rộng khác nhau, vị trí xuống dòng có thể khác thiết kế.

Toàn bộ chữ hiển thị trên website dùng **tiếng Việt có dấu**, gồm cả `alt`, `aria-label`, placeholder và thông báo. Dịch tự nhiên từ nội dung Figma, giữ nguyên tên thương hiệu và tên giống thú cưng thông dụng.

| Style | Cỡ / line-height | Weight |
|---|---|---|
| Heading 46 | 46 / 60px | 400, 500, 700 |
| Heading 36 | 36 / 54px | 400, 600, 700 |
| Heading 28 | 28 / 38px | 400, 500, 700 |
| Heading 24 | 24 / 36px | 400, 600, 700 |
| Body 20 Bold | 20 / 32px | 700 |
| Body 20 | 20 / 28px | 400, 500 |
| Body 16 | 16 / 24px | 400, 500, 700 |
| Body 14 | 14 / 20px | 400, 500, 700 |
| Body 12 | 12 / 18px | 400, 500, 700 |
| Body 10 | 10 / 16px | 400, 500, 700 |
| Body 8 | 8 / 12px | 400, 600, 700 |

Letter spacing của các style trên là `0`. Chữ trong hero và banner có thể không dùng các style này, nên phải đọc trực tiếp từ node.

## Layout

- Desktop: frame 1440px, nội dung chính rộng 1180px, lề 130px mỗi bên.
- Mobile: frame 414px, nội dung chính rộng 382px, lề 16px mỗi bên.
- Product Card desktop rộng 280px. Homepage có 4 cột; Category có 3 cột bên cạnh bộ lọc rộng 280px, khoảng cách giữa các cột card là 20px.
- Danh sách thú cưng mobile có 2 cột, mỗi cột 185px, cách nhau 12px.
- Figma chỉ có hai kích thước trên. Ở các kích thước trung gian, layout phải co giãn và không có cuộn ngang ngoài ý muốn.

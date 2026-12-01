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

Theo yêu cầu của người dùng, header không dùng nút chọn VND và ô tìm kiếm có trong Figma, kể cả icon tìm kiếm trên mobile. Giá vẫn hiển thị bằng VND.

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

## Ghi chú triển khai

- Hình trang trí dùng tọa độ Figma nhân với biến CSS `--u`. Hero mobile đã trừ 47px của StatusBar. Chấm trang trí được dời sang phải vì tiêu đề tiếng Việt dài hơn bản gốc.
- `image_scale` trong dữ liệu sản phẩm là tỉ lệ ảnh so với khung ảnh của thẻ.
- Mục menu có `url` là `null` chưa có trang đích nên đang bị vô hiệu hóa.
- Thú cưng, sản phẩm, danh mục, thương hiệu, bài viết, đơn hàng, liên hệ, email nhận tin và người dùng được đọc từ database. Trang tài khoản và đơn hàng dùng dữ liệu của người đang đăng nhập.
- Trang Category hiển thị 6 thú cưng mỗi trang, có bộ lọc, sắp xếp và phân trang. Kích thước và màu lông của 8 thú cưng đầu tiên là dữ liệu mẫu, không có trong Figma.
- Trang Product detail đọc `?id=`. Ảnh chính nằm ở `pets.image`, ảnh thêm nằm ở bảng `pet_images`. Nút chuyển ảnh chỉ hiện khi có từ hai ảnh. Thông tin chưa có được ghi là "Đang cập nhật". Đã bỏ dòng "Shih Tzu thuần chủng" trong Figma vì không khớp với Shiba.
- Mã thú cưng chưa bắt buộc duy nhất vì dữ liệu Figma có mã trùng, ví dụ `MO231`. Cần thống nhất quy tắc đặt mã trước khi thêm ràng buộc.
- Các form có `data-demo-form` chỉ hiện thông báo và không gửi dữ liệu khi JavaScript hoạt động. Khi làm backend, phải bỏ thuộc tính này và kiểm tra dữ liệu ở server.
- Đăng nhập và đăng ký không có trong Figma, được thiết kế theo phong cách Monito.

- Trang admin không có trong Figma, được thiết kế theo phong cách Monito. Admin gồm tổng quan, đơn hàng, thú cưng, sản phẩm, danh mục và thương hiệu, bài viết, liên hệ và nhận tin, người dùng.
- Admin đọc dữ liệu từ database và yêu cầu vai trò `admin`, nhưng chưa lưu thay đổi. `noindex` không phải biện pháp bảo mật.
- Phiên đăng nhập hết hạn sau 2 giờ không hoạt động. Đổi mật khẩu sẽ đăng xuất các thiết bị khác. Tài khoản mẫu có `password_hash` là `!` nên không thể đăng nhập.
- Trong 15 phút, mỗi cặp email và IP được thử sai 5 lần, mỗi IP được thử sai 20 lần. Giới hạn dùng `REMOTE_ADDR`; nếu web chạy sau reverse proxy, phải cấu hình để máy chủ web nhận đúng IP của khách. Không tự tin vào header `X-Forwarded-For`.
- Email chưa được xác minh và chưa thể thay đổi. **Không tự gắn đơn hàng cũ vào tài khoản chỉ vì trùng email.** Quên mật khẩu chưa hoạt động vì chưa có dịch vụ gửi email.
- Khi đưa lên server phải dùng HTTPS. Nếu HTTPS kết thúc ở reverse proxy, phải cấu hình để PHP nhận biết HTTPS và đặt cookie `Secure`.
- Nút đỏ của admin dùng `#b3261e` và `#8c1d18` để chữ dễ đọc hơn màu Pink Red.

- Sản phẩm, giỏ hàng, thanh toán, đơn hàng, tài khoản, giới thiệu, liên hệ, kiến thức và chính sách không có trang riêng trong Figma, được thiết kế theo phong cách Monito. Thẻ bài viết dựa trên node `129:1754`; nền nhãn dùng `#007ba8` để chữ dễ đọc hơn màu Blue Sea.
- Thú cưng được mua qua trang Liên hệ. Chỉ sản phẩm mới được thêm vào giỏ hàng.
- Giỏ hàng lưu ID và số lượng trong `localStorage` với khóa `monito_cart_v2`. Khóa cũ `monito_cart` không còn dùng vì ID sản phẩm đã thay đổi. Thanh toán hiện chỉ để dùng thử: không gửi thông tin, không tạo đơn hàng và sẽ xóa giỏ hàng sau khi hoàn tất.
- Khi làm backend, server phải tự lấy giá từ database, kiểm tra sản phẩm, số lượng và tồn kho, rồi mới tính tổng tiền. **Không tin giá hoặc tổng tiền gửi từ trình duyệt.** Đơn hàng phải lưu lại tên và giá tại thời điểm mua.
- Khách chỉ được xem đơn hàng của chính mình. Server lọc đơn hàng theo ID người đang đăng nhập.
- Thông tin cửa hàng, phí giao hàng, tài khoản ngân hàng và nội dung chính sách chưa có. Phải bổ sung thông tin chính thức trước khi bán hàng.

### Cần đối chiếu với Figma

| Phần | Node | Hiện trạng |
|---|---|---|
| Thẻ thú cưng mobile | `129:1628` | Kích thước lấy từ metadata, cỡ chữ suy ra từ chiều cao dòng |
| Banner giữa trang, mobile | `129:1742` | Vị trí dựa trên metadata, màu và hình nền là tạm |
| Category | `54:2541`, `108:7310` | Vị trí chính lấy từ metadata, màu và bo góc dựa trên ảnh desktop. Màu trong bộ lọc và hình nền banner desktop là ước lượng, banner mobile là tạm |
| Product detail | `104:2462`, `108:8882` | Vị trí chính lấy từ metadata, màu và bo góc dựa trên ảnh desktop. Thiếu ảnh Shiba, ảnh khách hàng và một số icon |
| Footer | `102:1465`, `129:1781` | Desktop đo từ ảnh, mobile là tạm. Thiếu icon mạng xã hội |
| Banner Adoption | `78:487` | Chưa làm |
| Pet knowledge | `98:1549`, `129:1751` | Đã làm theo thông số của một thẻ, thiếu ảnh của hai bài viết |

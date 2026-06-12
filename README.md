# StayBook WordPress Booking Website

Du an nay cung cap mot website WordPress booking khach san va homestay theo huong co the chay ngay tren local bang Docker, dong thoi tach rieng nghiep vu thanh plugin de de mo rong sau nay.

## Thanh phan chinh

- `wp-content/plugins/staybook-manager`: plugin booking xu ly nghiep vu.
- `wp-content/themes/staybook-starter`: theme giao dien landing, danh sach cho o va chi tiet dat phong.
- `docker-compose.yml`: moi truong WordPress + MySQL de chay local.

## Chuc nang da co

- Quan ly cho o bang Custom Post Type `Cho o`.
- Phan loai dia diem bang taxonomy `Khu vuc`.
- Ho so cho o chi tiet hon: dien tich, huong nhin, rating, so danh gia, tien dat coc, chinh sach huy, diem gan do va goi y trai nghiem.
- Search theo dia diem, ngay nhan phong, ngay tra phong, so khach va loai hinh.
- Kiem tra trung lich dat va ngay bi chan.
- Tinh gia theo dem, gia cuoi tuan, phi ve sinh, phi dich vu, phi khach vuot muc.
- Tao booking cho khach vang lai hoac thanh vien.
- Trang quan tri booking cho admin: loc, cap nhat trang thai, cap nhat thanh toan.
- Quan ly lich chan de khoa ngay khong cho dat.
- Email thong bao cho admin va khach.
- Trang frontend: landing page, listing, chi tiet cho o, form dat phong, trang theo doi booking.
- Tu dong tao mot so page mau va du lieu cho o demo khi kich hoat plugin.

## Cach chay local

1. Chay:

```bash
docker compose up -d
```

2. Mo `http://localhost:8080` va hoan tat cai dat WordPress.
3. Dang nhap admin, vao `Plugins`, kich hoat `StayBook Manager`.
4. Vao `Appearance > Themes`, kich hoat `StayBook Starter`.
5. Vao `Settings > Reading`, chon trang chu la page `Trang chu`.

## Cac shortcode chinh

- `[staybook_search]`: form tim kiem.
- `[staybook_listings]`: danh sach cho o.
- `[staybook_property]`: thong tin chi tiet cho o.
- `[staybook_booking_form]`: form booking.
- `[staybook_my_bookings]`: tra cuu booking cua nguoi dung.

## Quy trinh van hanh admin

1. Tao hoac chinh sua `Cho o`.
2. Gan `Khu vuc`, gia, suc chua, tien ich va thong tin nhan/tra phong.
3. Kiem tra booking moi trong menu `StayBook > Bookings`.
4. Doi trang thai `pending`, `confirmed`, `checked_in`, `completed`, `cancelled`.
5. Chan ngay trong `StayBook > Lich chan` khi can bao tri hoac giu lich offline.
6. Cau hinh email, tien te, phi dich vu trong `StayBook > Cai dat`.

## Ghi chu

- Du an hien ho tro `Dat truoc - thanh toan sau` va `Chuyen khoan`.
- Neu can ket noi cong thanh toan thuc te nhu VNPay, MoMo, Stripe hoac PayPal, co the mo rong tiep tren truong `payment_method` va hook xu ly thanh toan.

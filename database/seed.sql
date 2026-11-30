
SET NAMES utf8mb4;

-- =========================================
-- 1. DANH MỤC MỸ PHẨM
-- =========================================
INSERT INTO categories (CategoryName, Description)
VALUES
('Chăm sóc da', 'Các sản phẩm làm sạch, dưỡng ẩm và chăm sóc da'),
('Trang điểm', 'Các sản phẩm trang điểm khuôn mặt, mắt và môi'),
('Chăm sóc tóc', 'Các sản phẩm dầu gội, dầu xả và dưỡng tóc'),
('Chăm sóc cơ thể', 'Các sản phẩm dưỡng thể và chăm sóc cơ thể'),
('Chống nắng', 'Các sản phẩm bảo vệ da khỏi tia UV');

-- =========================================
-- 2. NHÀ CUNG CẤP
-- =========================================
INSERT INTO suppliers
(SupplierName, ContactName, Address, City, PostalCode, Country, Phone)
VALUES
('Công ty Mỹ phẩm ABC', 'Nguyễn Văn An',
 '01 Nguyễn Huệ', 'TP. Hồ Chí Minh', '700000', 'Việt Nam', '0901234567'),

('Công ty Mỹ phẩm XYZ', 'Trần Minh Bình',
 '25 Lê Lợi', 'Đà Nẵng', '550000', 'Việt Nam', '0912345678'),

('Công ty Beauty Việt', 'Lê Hoàng Anh',
 '18 Nguyễn Trãi', 'Cần Thơ', '900000', 'Việt Nam', '0923456789');

-- =========================================
-- 3. KHÁCH HÀNG
-- =========================================
INSERT INTO customers
(CustomerName, ContactName, Address, City, PostalCode, Country)
VALUES
('Nguyễn Minh Anh', 'Nguyễn Minh Anh',
 '12 Nguyễn Trãi', 'TP. Hồ Chí Minh', '700000', 'Việt Nam'),

('Trần Thanh Hà', 'Trần Thanh Hà',
 '35 Hùng Vương', 'Cần Thơ', '900000', 'Việt Nam'),

('Lê Quốc Bảo', 'Lê Quốc Bảo',
 '18 Lê Lợi', 'Trà Vinh', '870000', 'Việt Nam');

-- =========================================
-- 4. NHÂN VIÊN
-- =========================================
INSERT INTO employees
(LastName, FirstName, BirthDate, Photo, Notes)
VALUES
('Nguyễn', 'Hoàng Nam', '1995-05-15', NULL,
 'Nhân viên bán hàng'),

('Trần', 'Thúy An', '1997-09-20', NULL,
 'Nhân viên chăm sóc khách hàng');

-- =========================================
-- 5. ĐƠN VỊ VẬN CHUYỂN
-- =========================================
INSERT INTO shippers (ShipperName, Phone)
VALUES
('Giao Hàng Nhanh', '19001001'),
('Giao Hàng Tiết Kiệm', '19001002'),
('Viettel Post', '19008095');

-- =========================================
-- 6. TÀI KHOẢN NGƯỜI DÙNG
-- =========================================
-- Hash minh họa. Nên tạo mật khẩu bằng password_hash()
-- của PHP trước khi sử dụng đăng nhập thực tế.

INSERT INTO users
(FullName, Email, Password, Phone, Role, IsActive)
VALUES
('Quản trị viên', 'admin@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '0900000000', 'admin', TRUE),

('Nguyễn Minh Anh', 'minhanh@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '0901234567', 'customer', TRUE),

('Trần Thanh Hà', 'thanhha@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '0912345678', 'customer', TRUE),

('Lê Quốc Bảo', 'quocbao@gmail.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '0923456789', 'customer', TRUE);

-- =========================================
-- 7. THƯƠNG HIỆU
-- =========================================
INSERT INTO brands (BrandName, Description, Logo, Country)
VALUES
('CeraVe', 'Thương hiệu chăm sóc da', NULL, 'Mỹ'),
('La Roche-Posay', 'Thương hiệu dược mỹ phẩm', NULL, 'Pháp'),
('Maybelline', 'Thương hiệu mỹ phẩm trang điểm', NULL, 'Mỹ'),
('L’Oreal', 'Thương hiệu mỹ phẩm và chăm sóc tóc', NULL, 'Pháp'),
('Innisfree', 'Thương hiệu mỹ phẩm chăm sóc da', NULL, 'Hàn Quốc');

-- =========================================
-- 8. SẢN PHẨM
-- =========================================
INSERT INTO products
(ProductCode, ProductName, Description, Unit, Price,
 StockQuantity, IsActive, SupplierID, CategoryID, BrandID)
VALUES
('MP001', 'Sữa rửa mặt CeraVe',
 'Sữa rửa mặt giúp làm sạch da và duy trì độ ẩm.',
 'Chai', 250000, 100, TRUE, 1, 1, 1),

('MP002', 'Kem chống nắng La Roche-Posay',
 'Kem chống nắng hỗ trợ bảo vệ da trước tia UV.',
 'Tuýp', 450000, 80, TRUE, 2, 5, 2),

('MP003', 'Son môi Maybelline',
 'Son môi với màu sắc trẻ trung và hiện đại.',
 'Thỏi', 220000, 120, TRUE, 1, 2, 3),

('MP004', 'Dầu gội L’Oreal',
 'Dầu gội hỗ trợ làm sạch và chăm sóc tóc.',
 'Chai', 180000, 90, TRUE, 3, 3, 4),

('MP005', 'Toner Innisfree',
 'Nước cân bằng da hỗ trợ cấp ẩm và chăm sóc da.',
 'Chai', 320000, 70, TRUE, 2, 1, 5),

('MP006', 'Kem dưỡng ẩm CeraVe',
 'Kem dưỡng ẩm hỗ trợ duy trì hàng rào bảo vệ da.',
 'Hũ', 380000, 60, TRUE, 1, 1, 1),

('MP007', 'Phấn phủ Maybelline',
 'Phấn phủ hỗ trợ kiểm soát dầu và hoàn thiện lớp trang điểm.',
 'Hộp', 290000, 50, TRUE, 3, 2, 3),

('MP008', 'Kem dưỡng da Innisfree',
 'Sản phẩm dưỡng da với thành phần chiết xuất thực vật.',
 'Hũ', 350000, 45, TRUE, 2, 1, 5);

-- =========================================
-- 9. HÌNH ẢNH SẢN PHẨM
-- =========================================
INSERT INTO product_images
(ProductID, ImageFile, AltText, IsPrimary, SortOrder)
VALUES
(1, 'cerave-cleanser-1.jpg', 'Sữa rửa mặt CeraVe', TRUE, 1),
(1, 'cerave-cleanser-2.jpg', 'Sữa rửa mặt CeraVe mặt sau', FALSE, 2),
(2, 'laroche-sunscreen.jpg', 'Kem chống nắng La Roche-Posay', TRUE, 1),
(3, 'maybelline-lipstick.jpg', 'Son môi Maybelline', TRUE, 1),
(4, 'loreal-shampoo.jpg', 'Dầu gội L’Oreal', TRUE, 1),
(5, 'innisfree-toner.jpg', 'Toner Innisfree', TRUE, 1),
(6, 'cerave-moisturizer.jpg', 'Kem dưỡng ẩm CeraVe', TRUE, 1),
(7, 'maybelline-powder.jpg', 'Phấn phủ Maybelline', TRUE, 1),
(8, 'innisfree-cream.jpg', 'Kem dưỡng da Innisfree', TRUE, 1);

-- =========================================
-- 10. TRẠNG THÁI ĐƠN HÀNG
-- =========================================
INSERT INTO order_status (StatusName, Description)
VALUES
('Chờ xác nhận', 'Đơn hàng đang chờ quản trị viên xác nhận'),
('Đã xác nhận', 'Đơn hàng đã được xác nhận'),
('Đang chuẩn bị hàng', 'Đơn hàng đang được đóng gói'),
('Đang giao hàng', 'Đơn hàng đang được vận chuyển'),
('Đã giao hàng', 'Đơn hàng đã được giao thành công'),
('Đã hủy', 'Đơn hàng đã bị hủy');

-- =========================================
-- 11. ĐỊA CHỈ KHÁCH HÀNG
-- =========================================
INSERT INTO addresses
(UserID, RecipientName, Phone, AddressDetail,
 Ward, District, City, IsDefault)
VALUES
(2, 'Nguyễn Minh Anh', '0901234567',
 '12 Nguyễn Trãi', 'Phường Bến Thành', 'Quận 1',
 'TP. Hồ Chí Minh', TRUE),

(3, 'Trần Thanh Hà', '0912345678',
 '35 Hùng Vương', 'Phường An Cư', 'Quận Ninh Kiều',
 'Cần Thơ', TRUE),

(4, 'Lê Quốc Bảo', '0923456789',
 '18 Lê Lợi', 'Phường 1', 'TP. Trà Vinh',
 'Trà Vinh', TRUE);

-- =========================================
-- 12. ĐƠN HÀNG
-- =========================================
INSERT INTO orders
(OrderDate, CustomerID, EmployeeID, ShipperID,
 StatusID, TotalAmount, ShippingAddress, Phone, Note)
VALUES
('2026-11-20', 1, 1, 1, 5, 470000,
 '12 Nguyễn Trãi, TP. Hồ Chí Minh', '0901234567',
 'Giao giờ hành chính'),

('2026-11-21', 2, 2, 2, 4, 450000,
 '35 Hùng Vương, Cần Thơ', '0912345678',
 'Gọi trước khi giao'),

('2026-11-22', 3, 1, 1, 1, 320000,
 '18 Lê Lợi, Trà Vinh', '0923456789',
 'Giao hàng trong giờ hành chính'),

('2026-11-23', 1, 2, 3, 2, 830000,
 '12 Nguyễn Trãi, TP. Hồ Chí Minh', '0901234567',
 NULL);

-- =========================================
-- 13. CHI TIẾT ĐƠN HÀNG
-- =========================================
INSERT INTO orderdetail
(Quantity, UnitPrice, OrderID, ProductID)
VALUES
(1, 250000, 1, 1),
(1, 220000, 1, 3),
(1, 450000, 2, 2),
(1, 320000, 3, 5),
(1, 380000, 4, 6),
(1, 450000, 4, 2);

-- =========================================
-- 14. GIỎ HÀNG
-- =========================================
INSERT INTO carts (UserID)
VALUES
(2),
(3),
(4);

-- =========================================
-- 15. CHI TIẾT GIỎ HÀNG
-- =========================================
INSERT INTO cartdetail (CartID, ProductID, Quantity)
VALUES
(1, 1, 2),
(1, 3, 1),
(2, 5, 1),
(2, 6, 1),
(3, 2, 1),
(3, 8, 2);

-- =========================================
-- 16. THANH TOÁN
-- =========================================
INSERT INTO payments
(OrderID, PaymentMethod, PaymentStatus, Amount,
 PaymentDate, TransactionCode)
VALUES
(1, 'cod', 'paid', 470000,
 '2026-11-20 14:30:00', NULL),

(2, 'bank_transfer', 'paid', 450000,
 '2026-11-21 15:00:00', 'TXN001'),

(3, 'cod', 'pending', 320000,
 NULL, NULL),

(4, 'online', 'paid', 830000,
 '2026-11-23 10:30:00', 'TXN002');

-- =========================================
-- 17. ĐÁNH GIÁ SẢN PHẨM
-- =========================================
INSERT INTO reviews (UserID, ProductID, Rating, Comment)
VALUES
(2, 1, 5, 'Sản phẩm tốt, làm sạch da hiệu quả.'),
(3, 2, 4, 'Chất kem dễ sử dụng, đóng gói cẩn thận.'),
(2, 3, 5, 'Màu son đẹp, phù hợp sử dụng hằng ngày.'),
(4, 5, 5, 'Sản phẩm cấp ẩm tốt, rất hài lòng.'),
(3, 6, 4, 'Kem dưỡng có kết cấu dễ sử dụng.');

-- =========================================
-- 18. KHUYẾN MÃI
-- =========================================
INSERT INTO promotions
(PromotionCode, PromotionName, DiscountType, DiscountValue,
 StartDate, EndDate, Quantity, IsActive)
VALUES
('WELCOME10', 'Giảm giá khách hàng mới', 'percentage',
 10, '2026-11-01 00:00:00', '2026-12-31 23:59:59', 100, TRUE),

('BEAUTY50000', 'Giảm 50.000 đồng', 'fixed',
 50000, '2026-11-01 00:00:00', '2026-12-31 23:59:59', 50, TRUE),

('SALE20', 'Khuyến mãi mỹ phẩm cuối năm', 'percentage',
 20, '2026-11-01 00:00:00', '2026-12-31 23:59:59', 80, TRUE);

-- =========================================
-- 19. SẢN PHẨM YÊU THÍCH
-- =========================================
INSERT INTO favorites (UserID, ProductID)
VALUES
(2, 1),
(2, 2),
(2, 3),
(3, 5),
(3, 6),
(4, 8);

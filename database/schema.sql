-- 11. Bảng tài khoản người dùng
CREATE TABLE users (
    UserID INT AUTO_INCREMENT PRIMARY KEY,
    FullName VARCHAR(150) NOT NULL,
    Email VARCHAR(150) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Phone VARCHAR(20),
    Role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    IsActive BOOLEAN NOT NULL DEFAULT TRUE,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- 12. Bảng thương hiệu
CREATE TABLE brands (
    BrandID INT AUTO_INCREMENT PRIMARY KEY,
    BrandName VARCHAR(150) NOT NULL,
    Description TEXT,
    Logo VARCHAR(255),
    Country VARCHAR(100),
    IsActive BOOLEAN NOT NULL DEFAULT TRUE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- Bổ sung BrandID vào bảng sản phẩm
ALTER TABLE products
ADD BrandID INT,
ADD CONSTRAINT fk_products_brand
FOREIGN KEY (BrandID) REFERENCES brands(BrandID);


-- 13. Bảng giỏ hàng
CREATE TABLE carts (
    CartID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UpdatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_carts_user
        FOREIGN KEY (UserID) REFERENCES users(UserID)
        ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- 14. Chi tiết giỏ hàng
CREATE TABLE cartdetail (
    CartDetailID INT AUTO_INCREMENT PRIMARY KEY,
    CartID INT NOT NULL,
    ProductID INT NOT NULL,
    Quantity INT NOT NULL DEFAULT 1,
    CONSTRAINT chk_cart_quantity CHECK (Quantity > 0),
    CONSTRAINT uq_cart_product UNIQUE (CartID, ProductID),
    FOREIGN KEY (CartID) REFERENCES carts(CartID)
        ON DELETE CASCADE,
    FOREIGN KEY (ProductID) REFERENCES products(ProductID)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- 15. Bảng trạng thái đơn hàng
CREATE TABLE order_status (
    StatusID INT AUTO_INCREMENT PRIMARY KEY,
    StatusName VARCHAR(100) NOT NULL,
    Description TEXT
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- Bổ sung trạng thái vào đơn hàng
ALTER TABLE orders
ADD StatusID INT,
ADD TotalAmount DECIMAL(12,2) NOT NULL DEFAULT 0,
ADD ShippingAddress VARCHAR(255),
ADD Phone VARCHAR(20),
ADD Note TEXT,
ADD CONSTRAINT fk_orders_status
FOREIGN KEY (StatusID) REFERENCES order_status(StatusID);


-- 16. Bảng thanh toán
CREATE TABLE payments (
    PaymentID INT AUTO_INCREMENT PRIMARY KEY,
    OrderID INT NOT NULL,
    PaymentMethod ENUM('cod', 'bank_transfer', 'online')
        NOT NULL DEFAULT 'cod',
    PaymentStatus ENUM('pending', 'paid', 'failed', 'refunded')
        NOT NULL DEFAULT 'pending',
    Amount DECIMAL(12,2) NOT NULL,
    PaymentDate DATETIME,
    TransactionCode VARCHAR(100),
    FOREIGN KEY (OrderID) REFERENCES orders(OrderID)
        ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- 17. Bảng đánh giá sản phẩm
CREATE TABLE reviews (
    ReviewID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    ProductID INT NOT NULL,
    Rating INT NOT NULL,
    Comment TEXT,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_review_rating CHECK (Rating BETWEEN 1 AND 5),
    FOREIGN KEY (UserID) REFERENCES users(UserID),
    FOREIGN KEY (ProductID) REFERENCES products(ProductID),
    CONSTRAINT uq_user_product_review UNIQUE (UserID, ProductID)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- 18. Bảng khuyến mãi
CREATE TABLE promotions (
    PromotionID INT AUTO_INCREMENT PRIMARY KEY,
    PromotionCode VARCHAR(50) NOT NULL UNIQUE,
    PromotionName VARCHAR(150) NOT NULL,
    DiscountType ENUM('percentage', 'fixed') NOT NULL,
    DiscountValue DECIMAL(12,2) NOT NULL,
    StartDate DATETIME NOT NULL,
    EndDate DATETIME NOT NULL,
    Quantity INT DEFAULT 0,
    IsActive BOOLEAN DEFAULT TRUE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- 19. Bảng địa chỉ khách hàng
CREATE TABLE addresses (
    AddressID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    RecipientName VARCHAR(150) NOT NULL,
    Phone VARCHAR(20) NOT NULL,
    AddressDetail VARCHAR(255) NOT NULL,
    Ward VARCHAR(100),
    District VARCHAR(100),
    City VARCHAR(100),
    IsDefault BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (UserID) REFERENCES users(UserID)
        ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;


-- 20. Bảng sản phẩm yêu thích
CREATE TABLE favorites (
    FavoriteID INT AUTO_INCREMENT PRIMARY KEY,
    UserID INT NOT NULL,
    ProductID INT NOT NULL,
    CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_favorite UNIQUE (UserID, ProductID),
    FOREIGN KEY (UserID) REFERENCES users(UserID)
        ON DELETE CASCADE,
    FOREIGN KEY (ProductID) REFERENCES products(ProductID)
        ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
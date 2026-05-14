# Demo-Web-t-n
ĐH Hutech - Đồ án môn học phần Công nghệ phần mềm - Web bán đồ ăn

Giới thiệu: 
Đây là Web quản lý bán thức ăn được xây dựng trên mô hình MVC. 


Công nghệ được sử dụng cho Web: ASP.NET Core, SQL Server, Entity Framework, CSS/Bootstrap.

Có các chức năng chính bao gồm như: Cập nhật thông tin món ăn, cập nhật thông tin của danh mục của món ăn, Đăng ký và đăng nhập người dùng, Quản lý tài khoản của người dùng, Quản lý đặt bàn ăn tại nhà hàng , Quản lý đơn hàng, Thống kê doanh thu, Đặt đơn hàng món ăn.  

Cách để chạy web: 
1. Yêu cầu phải tải về Laragon.
(Vì Laragon là phần mềm được sử dụng phổ biến cho việc chạy thử nghiệm một trang web được tạo trong VS Code.)

2. Bấm chạy.
(Nếu không chạy được thì kiểm tra phần mục Dịch vụ và cổng trong cái Setting của Laragon(biểu tượng bánh răng) xem nó có khớp với số cổng không hoặc chỉnh số 80 trong mục Apache thành bất kỳ số nào cũng được miễn là khi chạy bắt buộc phải khớp số cổng. Cụ thể là: Localhost:<Số cổng của Apache>/ <Tên web của bạn> ==> bấm Chạy)

Lưu ý do sai sót về việc chuẩn bị chạy Demo web nên sẽ yêu cầu người dùng phải tự thực hiện như sau:

1. Nếu web vẫn không chạy được là do web thiếu database đã được tạo sẵn trước đó nên bắt buộc bạn phải tự nhập database vào trong Laragon thay vì là SQL Microsft.
  
2. Vào mục Database bấm Open. Nếu lỗi thì kiểm tra cổng SQL xem số có chính xác không.
  
3. Khi vào rồi bạn phải tự thêm cái Database vào. Database sẽ bao gồm Sản phẩm và Tài khoản. Sản phẩm sẽ bao gồm: Tên món ăn, Số tiền, Hình ảnh chèn vào, Số lượng món ăn khi đặt hàng. Tài khoản bao gồm: Tên tài khoản, email, số DT, Hình ảnh, Vai trò người dùng, Mật khẩu,...

-End-

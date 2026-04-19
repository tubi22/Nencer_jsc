<!DOCTYPE html>
<html lang="en">
<head>
    @include("layouts.head")
</head>
<body>
    <!-- Begin box login -->
    <!-- Tạo 1 khung để có thể kees thừa từ các file Blade khác -->
     @yield("content")
    <!-- End box login -->
    @include("layouts.footer")
</body>
</html>
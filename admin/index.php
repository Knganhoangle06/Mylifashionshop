<?php
require_once('../model/header.php');
require_once('../model/connect.php'); // file connect PDO
error_reporting(2);

// Xóa sản phẩm
if (isset($_GET['ps'])) {
    echo "<script type=\"text/javascript\">
alert(\"Bạn đã xóa sản phẩm thành công!\");
</script>";
}
if (isset($_GET['pf'])) {
    echo "<script type=\"text/javascript\">
alert(\"Không thể xóa sản phẩm!\");
</script>";
}

// Thêm sản phẩm
if (isset($_GET['addps'])) {
    echo "<script type=\"text/javascript\">
alert(\"Bạn đã thêm sản phẩm thành công!\");
</script>";
}
if (isset($_GET['addpf'])) {
    echo "<script type=\"text/javascript\">
alert(\"Thêm sản phẩm thất bại!\");
</script>";
}
?>

<!-- page content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h1 class="page-header"> Danh sách sản phẩm </h1>
            </div><!-- /.col -->

            <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                    <tr align="center">
                        <th> STT </th>
                        <th> Tên sản phẩm </th>
                        <th> Mã danh mục </th>
                        <th> Hình ảnh </th>
                        <th> Giá </th>
                        <th> Giảm giá </th>
                        <th> Chỉnh sửa </th>
                        <th> Xóa </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $sql = "SELECT * FROM products ORDER BY id DESC";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();

                        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($products as $row) {
                            $thumbImage = (!empty($row['image'])) ? "../" . $row['image'] : "";
                    ?>
                    <tr class="odd gradeX" align="center">
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category_id']); ?></td>
                        <td>
                            <img src="<?php echo htmlspecialchars($thumbImage); ?>" width="100px" height="100px">
                        </td>
                        <td><?php echo htmlspecialchars($row['price']); ?></td>
                        <td><?php echo htmlspecialchars($row['saleprice']); ?></td>

                        <td class="center">
                            <p><a href="product-edit.php?idProduct=<?php echo $row['id']; ?>"><i
                                        class="fa fa-pencil fa-lg" title="Chỉnh sửa"></i></a>
                            </p>
                        </td>
<td class="center">
                            <a href="product-delete.php?idProducts=<?php echo $row['id']; ?>"><i
                                    class="fa fa-trash-o fa-lg" title="Xóa"></i></a>
                        </td>
                    </tr>
                    <?php
                        }
                    } catch (PDOException $e) {
                        echo "Lỗi: " . $e->getMessage();
                    }
                    ?>
                </tbody>
            </table>
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div><!-- /#page-wrapper -->
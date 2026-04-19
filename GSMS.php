<html>

<head>
    <title>
        GSMS
    </title>

</head>

<body>

    <form method="post">
        <table border="12px">
            <tr>
                <td colspan="2" align="center">
                    Product Details
                </td>
            </tr>

            <tr>
                <td>
                    Product Name :
                </td>
                <td>
                    <input type="text" name="nm">
                </td>
            </tr>
            <tr>
                <td>
                    Product Qunatity :
                </td>
                <td>

                    <input type="number" name="qu"><br>
                </td>
            </tr>
            <tr>
                <td>
                    Product Price :
                </td>
                <td>

                    <input type="number" name="price"><br>
                </td>
            </tr>
            <tr>
                <td>

                    Product Type :
                </td>

                <td>
                    <input type="text" name="type"><br>
                </td>
            </tr>
            <tr>
                <td>

                    <input type="submit" name="insert" value="insert">
                </td>

                <td>

                    <input type="submit" name="Display" value="Display">
                </td>
            </tr>
        </table>
        <br>
    </form>
    <?php
    if (isset($_POST["insert"])) {
        $nm = $_POST["nm"];
        $qu = $_POST["qu"];
        $price = $_POST["price"];
        $type = $_POST["type"];

        $cn = mysqli_connect("localhost", "root", "") or die("Not connect");
        $a = mysqli_select_db($cn, "gsms") or die("Not connect");
        if (isset($nm))
            $q = mysqli_query($cn, "insert into product values('" . $nm . "','" . $qu . "','" . $price . "','" . $type . "')");
    }

    if (isset($_POST["Display"])) {


        $cn = mysqli_connect("localhost", "root", "") or die("Not connect");
        $a = mysqli_select_db($cn, "gsms") or die("Not connect");

        $q1 = mysqli_query($cn, "select * from product");

        $rows = mysqli_num_rows($q1);
        if ($rows == 0) {
            echo "Empty List!!!";
        } else {
            echo "<table border='2'>";
            echo "<tr>";
            echo "<th>";
            echo "product_name";
            echo "</th>";
            echo "<th>";
            echo "product_quantity";
            echo "</th>";
            echo "<th>";
            echo "product_price";
            echo "</th>";
            echo "<th>";
            echo "product_type";
            echo "</th>";
            echo "<th>";
            echo "Delete Product";
            echo "</th>";

            while ($array = mysqli_fetch_assoc($q1)) {
                echo "<tr>";
                echo "<td>";
                echo $array['product_name'];
                echo "</td>";
                echo "<td>";
                echo $array['product_quantity'];
                echo "</td>";
                echo "<td>";
                echo $array['product_price'];
                echo "</td>";
                echo "<td>";
                echo $array['product_type'];
                echo "</td>";
                echo "<td>";

                echo "<a href='GSMS.php?ide=" . $array['product_name'] . "'>Delete</a>";

                echo "</td>";
            }
        }
    }
    if (isset($_GET['ide'])) {
        $id = $_GET["ide"];
        $cn = mysqli_connect("localhost", "root", "") or die("Not connect");
        $a = mysqli_select_db($cn, "gsms") or die("Not connect");
        $q = mysqli_query($cn, "delete from product where product_name='" . $id . "'");
        header("location:GSMS.php");
    }
    ?>   
</body>

</html>
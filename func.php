<?/*
function show_categories() {
    include "bdconnect.php";
    $sql = "SELECT * FROM categories";
    $result = mysqli_query($link, $sql) or die("Query failed");
    while ($row = mysqli_fetch_array($result)) {
        $array_category[$row["id_cat"]] = $row["category"];
    };
    
    $str = "";
    foreach ($array_category as $key => $value) {
        $str = $str."<option value='".$key."'>".$value."</option>";
    }
    return $str;
}

function show_tovars($all = false) {
    include "bdconnect.php";

    $sql = "SELECT id, name, category, cena, kol, srok FROM tovars, categories WHERE tovars.id_cat=categories.id_cat";

    $category = $_POST["category"];
    if ($category == "Все" OR $all) {
        $sql = "SELECT id, name, category, cena, kol, srok FROM tovars, categories WHERE tovars.id_cat=categories.id_cat";
    } else {
        $sql = "SELECT id, name, category, cena, kol, srok FROM tovars, categories WHERE tovars.id_cat=categories.id_cat AND categories.id_cat=$category";
    }

    if(isset($_POST["sort"])){
        $cena=$_POST["cena"];
        if($cena=="0")
            $sql="SELECT id, name,category, cena, kol, srok FROM tovars,categories WHERE tovars.id_cat=categories.id_cat";
        if($cena=="min")
            $sql="SELECT id, name,category, cena, kol, srok FROM tovars,categories WHERE tovars.id_cat=categories.id_cat ORDER BY cena";
        if($cena=="max")
            $sql="SELECT id, name,category, cena, kol, srok FROM tovars,categories WHERE tovars.id_cat=categories.id_cat ORDER BY cena DESC";
    }

    $result = mysqli_query($link, $sql) or die("Query failed");
    $str = "";
    while ($row = mysqli_fetch_array($result)) {
        $str = $str . "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . $row["name"] . "</td>
            <td>" . $row["category"] . "</td>
            <td>" . $row["cena"] . "</td>
            <td>" . $row["kol"] . "</td>
            <td>" . $row["srok"] . "</td>
            <td><a href='tovar.php?id=".$row["id"]."'>Подробнее</a></td>
            <td>
                <form action='add_to_cart_handler.php' method='POST'>
                    <input type='hidden' name='tovar_id' value='".$row["id"]."'>
                    <input type='number' name='quantity' value='1' min='1' style='width:50px'>
                    <button type='submit'>🛒 Добавить</button>
                </form>
            </td>
        </tr>";
    }
    echo $str;
}

    
function categories(){
    include "bdconnect.php";
    $sql="SELECT * FROM categories";
    $result = mysqli_query($link,$sql) or die("Query failed");
    while( $row=mysqli_fetch_array($result)){
    $array_category[$row["id_cat"]]=$row["category"];
    };
    $str="";
    foreach($array_category as $key => $value){
    $str=$str. "<p name='".$key."' >".$value."</p>";
    }
    return $str;
    }
*/?>
<?
function show_categories() {
    include "bdconnect.php";
    $sql = "SELECT * FROM categories";
    $result = mysqli_query($link, $sql) or die("Query failed");
    while ($row = mysqli_fetch_array($result)) {
        $array_category[$row["id_cat"]] = $row["category"];
    };
    
    $str = "";
    foreach ($array_category as $key => $value) {
        $str = $str."<option value='".$key."'>".$value."</option>";
    }
    return $str;
}

function show_tovars($all = false) {
    include "bdconnect.php";
    
    // Базовый запрос
    $sql = "SELECT tovars.id, tovars.name, categories.category, tovars.cena, tovars.kol, tovars.srok 
            FROM tovars, categories 
            WHERE tovars.id_cat = categories.id_cat";
    
    // Проверяем фильтр по категории (только если отправлена форма)
    if (isset($_POST["filter"]) && isset($_POST["category"]) && $_POST["category"] != "Все" && !$all) {
        $category = (int)$_POST["category"];
        $sql = "SELECT tovars.id, tovars.name, categories.category, tovars.cena, tovars.kol, tovars.srok 
                FROM tovars, categories 
                WHERE tovars.id_cat = categories.id_cat 
                AND categories.id_cat = $category";
    }
    
    // Проверяем сортировку
    if (isset($_POST["sort"]) && isset($_POST["cena"])) {
        $cena = $_POST["cena"];
        if ($cena == "min") {
            $sql .= " ORDER BY tovars.cena";
        } elseif ($cena == "max") {
            $sql .= " ORDER BY tovars.cena DESC";
        }
    }
    
    $result = mysqli_query($link, $sql) or die("Query failed: " . mysqli_error($link));
    $str = "";
    while ($row = mysqli_fetch_array($result)) {
        $str = $str . "<tr>
            <td>" . $row["id"] . "</td>
            <td>" . htmlspecialchars($row["name"]) . "</td>
            <td>" . htmlspecialchars($row["category"]) . "</td>
            <td>" . $row["cena"] . "</td>
            <td>" . $row["kol"] . "</td>
            <td>" . $row["srok"] . "</td>
            <td><a href='tovar.php?id=".$row["id"]."'>Подробнее</a></td>
            <td>
                <form action='add_to_cart_handler.php' method='POST' style='display:inline-block;'>
                    <input type='hidden' name='tovar_id' value='".$row["id"]."'>
                    <input type='number' name='quantity' value='1' min='1' style='width:50px;'>
                    <button type='submit'>Добавить</button>
                </form>
            </td>
        </tr>";
    }
    echo $str;
}

function categories(){
    include "bdconnect.php";
    $sql="SELECT * FROM categories";
    $result = mysqli_query($link,$sql) or die("Query failed");
    while( $row=mysqli_fetch_array($result)){
        $array_category[$row["id_cat"]]=$row["category"];
    };
    $str="";
    foreach($array_category as $key => $value){
        $str=$str. "<p name='".$key."' >".$value."</p>";
    }
    return $str;
}

function add_to_cart($tovar_id, $quantity = 1) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$tovar_id])) {
        $_SESSION['cart'][$tovar_id] += $quantity;
    } else {
        $_SESSION['cart'][$tovar_id] = $quantity;
    }
}

function remove_from_cart($tovar_id) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['cart'][$tovar_id])) {
        unset($_SESSION['cart'][$tovar_id]);
    }
}

function update_cart_quantity($tovar_id, $quantity) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if ($quantity <= 0) {
        remove_from_cart($tovar_id);
    } else {
        $_SESSION['cart'][$tovar_id] = $quantity;
    }
}

function get_cart_items() {
    include "bdconnect.php";
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $cart_items = [];
    
    if (!empty($_SESSION['cart']) && isset($link)) {
        $ids = array_keys($_SESSION['cart']);
        $ids_str = implode(',', array_map('intval', $ids));
        
        $query = "SELECT tovars.id, tovars.name, categories.category, tovars.cena, tovars.kol, tovars.srok 
                  FROM tovars, categories 
                  WHERE tovars.id_cat = categories.id_cat 
                  AND tovars.id IN ($ids_str)";
        $result = mysqli_query($link, $query);
        
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $row['quantity'] = $_SESSION['cart'][$row['id']];
                $row['subtotal'] = $row['cena'] * $row['quantity'];
                $cart_items[] = $row;
            }
        }
    }
    
    return $cart_items;
}

function get_cart_total_count() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

function get_cart_total_sum() {
    include "bdconnect.php";
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $total = 0;
    
    if (!empty($_SESSION['cart']) && isset($link)) {
        $ids = array_keys($_SESSION['cart']);
        $ids_str = implode(',', array_map('intval', $ids));
        
        $query = "SELECT id, cena FROM tovars WHERE id IN ($ids_str)";
        $result = mysqli_query($link, $query);
        
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $total += $row['cena'] * $_SESSION['cart'][$row['id']];
            }
        }
    }
    
    return $total;
}

function clear_cart() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['cart'] = [];
}
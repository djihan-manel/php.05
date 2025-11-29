<?php
$output = "";
if(isset($_POST["sort"])){
    $nums = explode(",", $_POST["numbers"]);
    sort($nums);
    $output = implode(" - ", $nums);
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>ترتيب الأرقام</h2>

<form method="post">
    أدخل أرقام مفصولة بفواصل: <br>
    <input type="text" name="numbers" placeholder="مثال: 5,2,8,1"><br>
    <button name="sort">رتّب</button>
</form>

<?php if($output!=="") echo "<p>النتيجة: $output</p>"; ?>
</body>
</html>

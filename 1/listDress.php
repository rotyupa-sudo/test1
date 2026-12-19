<html>
<head>
<meta charset="utf-8">


<!-- Google Font : Prompt -->
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<title>Seven Data</title>
<style>
/* ใช้ฟอนต์ Prompt ทั้งหน้า */
* {
  font-family: 'Prompt', sans-serif;
}

body {
  background-color: #ff8234; /*สีพื้นหลัง*/
  background-image: url(information.gif); /*ภาพ gif*/
  background-position: center; /*จัดภาพให้ตรงกลาง*/
  background-size: cover; /*ขยายภาพ*/
  background-repeat: no-repeat; /*ห้ามทำซ้ำภาพพื้นหลัง*/
  place-items: center; /*จัดให้ทุกอย่างอยู่กลาง*/
  margin-top: 350px; /* เพิ่มระยะห่างจากแท็บด้านบน */
}

table{
  border-collapse: collapse; /* รวมขอบของตาราง */
  background: rgba(255, 255, 255, 0.3); /*พื้นหลัง*/
  border: 1px solid #ffffff; /* ขอบตาราง */
  backdrop-filter: blur(10px); /*เบลอกรอบ*/
  max-width: auto; /*กำหนดความกว้างสูง*/
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /*เพิ่มเงา*/
}

th{
  padding: .9rem 1rem; /* เพิ่มระยะห่างให้กับข้อความใน th */
  background: rgba(255, 255, 255, 0.74); /* พื้นหลัง*/
  border: none; /* ไม่ใส่ขอบ */
  font-size: 20px; /* ขนาดตัวอักษร */
  color: #405a2b; /* สีตัวอักษร */
}

td{
  padding: 14px; /* เพิ่มระยะห่างใน td */
  max-height: 80%; /* จำกัดความสูง */
  border: none; /* ไม่ใส่ขอบ */
  font-size: 17px; /* ขนาดตัวอักษร */
  color: #000000; /* สีตัวอักษร */
}

button{
  background: #c9521e; /* สีพื้นหลังปุ่ม */
  border: none; /* ไม่ใส่ขอบ */
  font-size: 24px; /* ขนาดตัวอักษร */
  padding: 5px 10px ; /* เพิ่มระยะห่างภายในปุ่ม */
  border-radius: 10px;  /* ขอบโค้ง */
  color: #ffffff; /* สีตัวอักษร */
  transition: all 0.3s ease; /*เคลื่อนไหวนุ่มนวล */
}

button:hover{
  background-color: #c9511ec4; /*พื้นหลัง*/
}

</style>
</head>

<body>

<?php
$host = "localhost";
$user = "root";
$pass = "12345678";
$dbname = "Rentdress";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("ไม่สามารถติดต่อฐานข้อมูล MySQL ได้");
}
mysqli_set_charset($conn, "utf8");

$sql = "SELECT * FROM dress";
$result = mysqli_query($conn, $sql);
?>

<div class="center">
  <button onclick="window.location.href='addDress.html';">เพิ่มข้อมูลการเช่าชุด</button>
  </select>
  </div>
</div>

<br>

<table align="center" width="80%">
  <tr align="center">
    <th>ID</th>
    <th>ชื่อลูกค้า</th>
    <th>เบอร์โทร</th>
    <th>ที่อยู่</th>
    <th>ประเภทชุด</th>
    <th>วันคืนชุด</th>
    <th>สถานะ</th>
    <th>แก้ไข</th>
    <th>ลบ</th>
  </tr>

<?php
while ($data = mysqli_fetch_assoc($result)) {
?>
  <tr align="center">
    <td><?= $data['CID']; ?></td>
    <td align="left"><?= $data['CNAME']; ?></td>
    <td align="center"><?= $data['CPHONE']; ?></td>
    <td align="left"><?= $data['CADD']; ?></td>
    <td align="center"><?= $data['CTYPE']; ?></td>
    <td align="center"><?= $data['CDATE']; ?></td>
    <td align="center">
      <?php
       if ($data['CAVA'] == 'คืนแล้ว') {
      echo '<span style="background-color: #405a2b; color: white; text-align: center; border-radius: 10px; padding: 5px 10px ; ">' . $data['CAVA'] . '</span>';
      } else {
      echo '<span style="background-color: #c9521e; color: white; text-align: center; border-radius: 10px; padding: 5px 10px ; ">' . $data['CAVA'] . '</span>';
      }
      ?>
<td>
  <a href="editDress.php?cid=<?= $data['SID']; ?>"
     style="background-color: #c9521e; color: white; padding: 5px 10px; border-radius: 10px; text-decoration: none; cursor: pointer;">
     แก้ไข
  </a> 
</td>
<td>
  <a href="delDress.php?cid=<?= $data['CID']; ?>"
     onclick="return confirm('ต้องการจะลบข้อมูลหรือไม่ ?');"
     style="background-color: #ffffff; color: #c9521e; padding: 5px 10px; border-radius: 10px; text-decoration: none; cursor: pointer;">
     X
  </a>
</td>

  </tr>
<?php
}
mysqli_close($conn);
?>
</table>

</body>
</html>

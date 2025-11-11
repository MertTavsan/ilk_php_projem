
<title>merttavsanapp</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"></head>
<link rel="icon" href="uploads/Mert Tavşan Özgeçmiş (4).jpg" type="image/x-icon">

<style>
    body,h1,h2,h3,h4,h5,p,div {font-family: "Raleway", sans-serif}
    table {
        font-family: "Raleway", sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td, th {
        font-family: "Raleway", sans-serif;
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    }
    tr:nth-child(odd) {
        background-color: #aaaaaa;
    }

    input,select{
        font-family: "Raleway", sans-serif;
        margin:5px;
        width:300px;
        border-radius:6px;
        background-color: rgba(193, 239, 75, 0.94);
    }
    form{
        font-family: "Raleway", sans-serif;
        margin-left: auto;
        margin-right: auto;

    }
</style>
<body>

<div class="w3-content" style="max-width:1400px" id="content">

    <header class="w3-container w3-center w3-padding-32" id="header">
        <h1 align="center"><b>ADMİN PANELİ</b></h1>
        <p><span class="w3-tag" id="altbaslik">ACCOUNTS</span> MODÜLÜ </p>
    </header>




    <!-- Sol bölüm -->
    <div class="w3-col l8 s12">
        
        <!-- Blog entry -->
        <div class="w3-card-4 w3-margin w3-white">

            <div class="w3-container">
                <h3><b>DOSYA YÜKLE</b></h3>
                <h5>Bugün, <span class="w3-opacity">
                     <?php
                     $now = new DateTime("now", new DateTimeZone("Europe/Istanbul"));
echo $now->format("d.m.Y"); ?>
                </span></h5>
            </div>

            <div class="w3-container">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                    <input class="w3-button w3-padding-large w3-white w3-border" type="file" name="fileToUpload" id="fileToUpload">
                    <input class="w3-button w3-padding-large w3-white w3-border" type="file" name="files[]" multiple="multiple">
                    <input class="w3-button w3-padding-large w3-white w3-border" type="submit" value="Dosya Yükle" name="file_upload">
                </form>
                <div class="w3-row">
                    <div class="w3-col m8 s12">
                        <p><button class="w3-button w3-padding-large w3-white w3-border" ><b>DOSYA GÖNDER »</b></button></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog entry -->
        <div class="w3-card-4 w3-margin w3-white">

            <div class="w3-container">
                <h3><b>AYARLARI KAYDET</b></h3>
                <h5>Bugün, 
                    <span class="w3-opacity">
                 <?php
                     $now = new DateTime("now", new DateTimeZone("Europe/Istanbul"));
echo $now->format("d.m.Y"); ?>
                    </span></h5>
            </div>

            <div class="w3-container">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <input class="w3-button w3-padding-large w3-white w3-border" type="text" id="bgColor" name="bgColor" placeholder="bgColor yazınız, config ayarlarına kaydedilecektir.">
                   
                    <input class="w3-button w3-padding-large w3-white w3-border" type="submit" name="config" value="Ayarları kaydet.">
                </form>
                <div class="w3-row">
                    <div class="w3-col m8 s12">
                        <p><button class="w3-button w3-padding-large w3-white w3-border" ><b>AYARLARI KAYDET »</b></button></p>
                    </div>
                                        <div class="w3-col m4 w3-hide-small">
                                            <p><span class="w3-padding-large w3-right"><b>Toplam Kayıt  </b> <span id="toplam_kayit" class="w3-badge">2</span></span></p>
                                       </div>
                </div>
            </div>
        </div>

        <!-- END BLOG ENTRIES -->
    </div>

    <!-- Introduction menu -->
    <div class="w3-col l4">


        <!-- Labels / tags -->
        <div class="w3-card w3-margin">
            <div class="w3-container w3-padding">
                <h4 id="tags">Kayıtlar</h4>
            </div>
            <div class="w3-container w3-white">
                <p>
                    <?php

/*
                    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "test";
                    $conn = new mysqli($servername, $username, $password, $dbname);
      */              
                    
                    $conn = new SQLite3('app.db');

                    $result=$conn->query("select * from Products");

                //$r=$result->fetch_assoc();
                $r=$result->fetchArray(SQLITE3_ASSOC);  
                    echo "<span class='w3-tag w3-black w3-margin-bottom'>".$r["name"]."</span>";
                    //while($r=$result->fetch_assoc())
                         while ($r = $result->fetchArray(SQLITE3_ASSOC))
                        {
                        echo "<span class='w3-tag w3-light-grey w3-small w3-margin-bottom'>".$r["name"]."</span>";
                    }
                    ?>
                </p>
            </div>
        </div>

        <!-- END Introduction Menu -->
    </div>
    <br><br><br><hr>



    <div class="w3-card w3-margin">
        <div class="w3-container w3-padding">
            <h4 id="tags">Kayıt İşlemleri</h4>
        </div>
        <div class="w3-container w3-white">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

 <input class="w3-button w3-padding-large w3-white w3-border" type="text" name="fname" placeholder="Eklenecek yada güncellenecek kayıt girin">
 <select class='w3-button w3-padding-large w3-white w3-border' name="fnamedel" placeholder="Silinecek yada güncellenecek kayıt girin">
  <option></option>
<?php


  //config e kaydetme

function save_settings() {
    $handle = fopen("config.php", "w+");
    $content = "<?php\n";
    $content .= "\$bgColor='".$_REQUEST['bgColor']."';\n";

    $content .= "?>";
    fputs($handle, $content);
    fclose($handle);
}

function save_devices_and_ips() {
    $handle = fopen("devices_and_ips_log.txt", "a+");
    $content = "Benim Cihaz IP'si: {$_SERVER["REMOTE_ADDR"]}\nCihaz ve Tarayıcı: {$_SERVER["HTTP_USER_AGENT"]}\nTarih ve saat: ".date_create('now')->format('Y-m-d H:i:s')." \n\n";

    fputs($handle, $content);
    fclose($handle);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_REQUEST['config'])) save_settings();


//file_type a göre kısıtlanmalar eklenebilir.
    if(isset($_REQUEST["file_upload"])){
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
        move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
        echo $_FILES["fileToUpload"]["name"]." yüklendi.";
        //multiple files
        foreach ($_FILES["files"]["name"] as $index=>$name){
            $target_file = $target_dir . basename($name);
            move_uploaded_file($_FILES["files"]["tmp_name"][$index], $target_file);
            echo $name." yüklendi.";
        }

    }

}

require_once("config.php");
/*
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "test";

$conn = new mysqli($servername, $username, $password, $dbname);
*/
$conn = new SQLite3('app.db');

$tablo_adi="Products";
$alan_adi="name";
$id_alan_adi='id';

echo "<script>
document.getElementById('bgColor').value='$bgColor';
document.body.style.backgroundColor='$bgColor';
</script>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // collect value of input field
    if (isset($_REQUEST['ekle']) || isset($_REQUEST['guncelle']) || isset($_REQUEST['sil'])){
        $name = $_POST['fname'];
        $namedel= $_POST['fnamedel'];
    }
    if (isset($_POST['delete'])) $delete=$_POST['delete'];
   
    
        if(isset($_REQUEST['guncelle'])) $conn->query("UPDATE $tablo_adi SET $alan_adi='{$name}' WHERE $id_alan_adi='{$namedel}' ");
        else if(isset($_REQUEST['ekle'])) $conn->query("INSERT INTO $tablo_adi ($id_alan_adi,$alan_adi) VALUES (UUID(),'{$name}')");
        else if(isset($_REQUEST['sil'])) $conn->query("DELETE FROM $tablo_adi WHERE $id_alan_adi='{$namedel}' ");
        else if(!empty($delete)) $conn->query("DELETE FROM $tablo_adi WHERE $id_alan_adi='{$delete}' ");

        else if(!empty($delete)) $conn->query("DELETE FROM $tablo_adi WHERE $id_alan_adi='{$delete}' ");
        else if(!empty($delete)) $conn->query("DELETE FROM $tablo_adi WHERE $id_alan_adi='{$delete}' ");
        else if (isset($_REQUEST['guncelle_tablo'])) $conn->query("UPDATE $tablo_adi SET $alan_adi='{$_REQUEST['text_tablo']}' WHERE $id_alan_adi='{$_REQUEST['id_tablo']}' ");
        else if (isset($_REQUEST['sil_tablo'])) $conn->query("DELETE FROM $tablo_adi WHERE $id_alan_adi='{$_REQUEST['id_tablo']}' ");
}

$kayitlar="";
//echo "<script> toplam_kayit.innerText={$conn->query("select count(*) toplam_kayit from {$tablo_adi}")->fetch_assoc()['toplam_kayit']} </script>";
echo "<script> toplam_kayit.innerText={$conn->query("select count(*) toplam_kayit from {$tablo_adi}")->fetchArray(SQLITE3_ASSOC)['toplam_kayit']} </script>";

$result=$conn->query("select * from $tablo_adi");
// while($r=$result->fetch_assoc())
    while ($r = $result->fetchArray(SQLITE3_ASSOC))
    {
   echo "<option value='".$r["$id_alan_adi"]."'>".$r["$alan_adi"]."</option>";
   $kayitlar.="<tr>
   <th>{$r["$alan_adi"]}</th>
   <th>
   <form method='post' action='".htmlspecialchars($_SERVER['PHP_SELF'])."'>
   <input class='w3-button w3-padding-large w3-white w3-border' type='hidden' name='id_tablo' value='{$r["$id_alan_adi"]}'>
   <input class='w3-button w3-padding-large w3-white w3-border' type='text' name='text_tablo' value='{$r["$alan_adi"]}'>
   <input class='w3-button w3-padding-large w3-white w3-border' type='submit' name='guncelle_tablo' value='Güncelle'>
   <input class='w3-button w3-padding-large w3-white w3-border' type='submit' name='sil_tablo' value='Sil'>
   </form></th></tr>";
}

?>
  </select>

        <input class="w3-button w3-padding-large w3-white w3-border" type="submit" name="ekle" value="Ekle">
        <input class="w3-button w3-padding-large w3-white w3-border" type="submit" name="guncelle" value="Güncelle">
        <input class="w3-button w3-padding-large w3-white w3-border" type="submit" name="sil" value="Sil">
   </form></div></div>

<!--Eğer üstte kayıt girilip alttaki seçildiyse alttaki kaydı üstteki ile günceller, <br>-->
<!--Eğer üstte kayıt girilip alttaki seçilmediyse üsttekini yeni kaydeder, <br>-->
<!--Eğer üstte kayıt girilmedi alttaki seçildiyse alttaki kaydı siler, <br>-->
    <hr>

    <div class="w3-card w3-margin">
        <div class="w3-container w3-padding">
            <h4 id="tags">TÜM KAYITLAR</h4>
        </div>
        <div class="w3-container w3-white">

<table>
<?php echo $kayitlar ?>
</table></div></div>


    <script src="https://www.gstatic.com/firebasejs/6.0.0/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/6.0.0/firebase-auth.js"></script>
    <script src="https://www.gstatic.com/firebasejs/6.0.0/firebase.js"></script>
    <script>
        // Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyD46_a-TpniUOsdjYV_7_PWXcdAudR7R_k",
            authDomain: "versiyon-kontrol-mekanizmasi.firebaseapp.com",
            databaseURL: "https://versiyon-kontrol-mekanizmasi-default-rtdb.firebaseio.com",
            projectId: "versiyon-kontrol-mekanizmasi",
            storageBucket: "versiyon-kontrol-mekanizmasi.firebasestorage.app",
            messagingSenderId: "835738529966",
            appId: "1:835738529966:web:f8cb194cbeb6eee7ed3d3f",
            measurementId: "G-3Y8G7QGQDT"
        };

        // Initialize Firebase
        const app = firebase.initializeApp(firebaseConfig);

        var db=firebase.database();

        //ekleme , güncelleme
        db.ref("<?php echo $tablo_adi ?>").child(0).set("000mert-ppp");
        var vall="";

        // db.ref().on('value', (snapshot) => {
        db.ref("<?php echo $tablo_adi ?>").on('value', (snapshot) => {
            vall = snapshot.val();
            for (var key in vall) {
                console.log(key);
                //typeof(vall[key])=="object"
                firebase_table.innerHTML+=
                    "<tr> <th>"+key+"</th> <th>"+vall[key]+"</th></tr>";
            }

            // updateStarCount(postElement, data);
        });


        const auth = firebase.auth();
        var user="";
        var errorCode="";
        var errorMessage = "";
        var errorSMS = "";

        //diğer örnekleri firebase.php den al


    </script>
    <div class="w3-card w3-margin">
        <div class="w3-container w3-padding">
            <h4 id="tags">TÜM KAYITLAR (FIREBASE)</h4>
        </div>
        <div class="w3-container w3-white">

            <table id="firebase_table">

            </table></div></div>


    <div class="w3-card w3-margin">
        <div class="w3-container w3-padding">
            <h4 id="tags">TÜM KAYITLAR (BİLGİSAYARIMDAKİ XAMPP APACHE SUNUCU)</h4>
        </div>
        <div class="w3-container w3-white">

            <table id="sunucum_table">

<?php
$url1 = 'http://merttavsan.ddnsfree.com/my_app/api.php';

$ch1 = curl_init($url1);

curl_setopt($ch1, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch1, CURLOPT_CUSTOMREQUEST, "GET"); // HTTP yöntemi (GET, POST, PUT, DELETE)

/*curl_setopt($ch1, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);*/
$response = curl_exec($ch1);

foreach(json_decode($response) as $key=>$value){
    echo "<tr><th>{$key}</th><th>{$value->name}</th></tr>";
}
curl_close($ch1);
?>
            </table></div></div> 


            <div class="w3-card w3-margin">
        <div class="w3-container w3-padding">
            <h4 id="tags_iis">TÜM KAYITLAR (BİLGİSAYARIMDAKİ IIS ASP.NET SUNUCU)</h4>
        </div>
        <div class="w3-container w3-white">

            <table id="sunucum_iis_table">
<?php
//$url2 = 'http://merttavsan.ddnsfree.com:100/Home/apis';
$url2 = 'http://merttavsan.ddnsfree.com/my_app/apias.php';
$ch2 = curl_init($url2);

curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch2, CURLOPT_CUSTOMREQUEST, "GET"); // HTTP yöntemi (GET, POST, PUT, DELETE)
/*curl_setopt($ch1, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);*/

$response = curl_exec($ch2);
foreach(json_decode($response) as $key=>$value){
    echo "<tr><th>{$key}</th><th>{$value->c1}</th><th>{$value->c2}</th><th>{$value->c3}</th></tr>";
}
curl_close($ch2);
?>
            </table></div></div>        

<table>

<?php
save_devices_and_ips();
?>

</table>
        </div></div>

    <!-- END w3-content -->
</div>

<footer class="w3-container w3-dark-grey w3-padding-32 w3-margin-top">
    <button class="w3-button w3-black w3-disabled w3-padding-large w3-margin-bottom">Previus</button>
    <button class="w3-button w3-black w3-padding-large w3-margin-bottom"><a href="#header" >Up ^</a></button>
    <button class="w3-button w3-black w3-padding-large w3-margin-bottom"><a href="/SuiteCRM-7.14.5" target="_blank">Next »</a></button>
    <p>Bu sayfa <span class="w3-tag" id="altbaslik">MERT TAVŞAN </span> tarafından hazırlandı ve sunucusu kendi bilgisayarında saklanmaktadır.</p>
</footer>
</body>



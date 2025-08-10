<?php
session_start();
$servername = "localhost";
$username = "u845846487_obax";
$password = "Amman9270.com";
$dbname = "u845846487_lawers";
$user = $_SESSION["admin"];
$ftp_server = '141.136.39.165';
$ftp_username = 'u845846487';
$ftp_password = 'Amman9270.com';

$delete11 = $_SESSION["delete11"];
$delete12 = $_SESSION["delete12"];
$in = $_SESSION["in"];
$out = $_SESSION["out"];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Connect to the FTP server
$conn_id = ftp_connect($ftp_server);
ftp_login($conn_id, $ftp_username, $ftp_password);

if (isset($_POST['download'])) {
    $file_path = $_POST['file_path'];

    // Check if the file exists
    if (file_exists($file_path)) {
        // Set the appropriate headers for file download
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));

        // Read and output the file contents
        readfile($file_path);
        exit;
    } else {
        echo "File not found.";
    }
}

if (isset($_POST['delete'])) {
    $file_id = $_POST['file_id'];
    // Get the file path from the database
    $sql = "SELECT path FROM documents WHERE id = $file_id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $file_path = $row["path"];

        // Delete file from FTP server
        if (ftp_delete($conn_id, $file_path)) {
            echo "File deleted from FTP server successfully";
        } else {
            echo "Error deleting file from FTP server";
        }

        // Delete record from the database
        $sql = "DELETE FROM documents WHERE id = $file_id";
        if ($conn->query($sql) === TRUE) {
            echo "File deleted from database successfully";
        } else {
            echo "Error deleting file from database: " . $conn->error;
        }
    } else {
        echo "File not found in the database";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Files Viewer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <style>
        #fileList {
            display: flex;
            flex-wrap: wrap;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        #fileList li {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 200px;
            margin: 10px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0px 0px 5px #ccc;
            transition: box-shadow 0.2s, transform 0.2s;
            cursor: pointer;
        }

        #fileList li:hover,
        #fileList li:focus {
            box-shadow: 0px 0px 10px #ccc;
            transform: translateY(-5px);
        }

        #fileList li.active {
            background-color: #f5f5f5;
        }

        #fileList li img {
            width: 100%;
            height: auto;
        }

        #fileList li span {
            display: block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div style="text-align: center; margin-top: 20px;">
    <a href="controle.php" class="btn btn-primary">الصفحة الرئيسية</a>
</div>
<h1 style="text-align: center;color: #00169B;">عارض الملفات</h1>

<div class='container'>
    <div class='row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4'>
        <?php
        $sql = "SELECT * FROM documents where customer_id =$out";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $path = $row["path"];
                $name = $row["name"];
                $customer_id = $row["customer_id"];
                $time = $row["time"];
                $date = $row["date"];
                $file_id = $row["id"];

                // Determine file type and set image source accordingly
                $file_extension = pathinfo($path, PATHINFO_EXTENSION);
                switch ($file_extension) {
                    case 'pdf':
                        $icon_src = 'images/media_photo/pdf.png';
                        break;
                    case 'doc':
                    case 'docx':
                        $icon_src = 'images/media_photo/word.png';
                        break;
                    case 'zip':
                        $icon_src = 'images/media_photo/rar.png';
                        break;
                    case 'rar':
                        $icon_src = 'images/media_photo/rar.png';
                        break;
                    case 'ppt':
                    case 'pptx':
                        $icon_src = 'images/media_photo/ppt.png';
                        break;
                    case 'xls':
                    case 'xlsx':
                        $icon_src = 'images/media_photo/excel.png';
                        break;
                    default:
                        $icon_src = 'images/media_photo/file.png';
                        break;
                }
                ?>
                <div class='col'>
                    <div class='card'>
                        <!-- Card image and body -->
                        <img src='<?php echo $icon_src; ?>' class='card-img-top' alt='<?php echo $name; ?>'>
                        <div class='card-body'>
                            <h5 class='card-title'><?php echo $name; ?></h5>
                            <p class='card-text'><?php echo "Customer ID: $customer_id <br> Date: $date <br> Time: $time"; ?></p>
                            <!-- Delete button -->
                            <form method='post'>
                                <input type='hidden' name='file_id' value='<?php echo $file_id; ?>'>
                                <button type='submit' name='delete' class='btn btn-danger'>Delete</button>
                            </form>
                            <!-- Download button -->
                            <form method='post'>
                                <input type='hidden' name='file_path' value='<?php echo $path; ?>'>
                                <button type='submit' name='download' class='btn btn-primary'>Download</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "No files found";
        }
        ?>
    </div>
</div>

<script>
    function gohome() {
        window.location.href = "controle.php";
    }
</script>

<?php
$conn->close();
?>
</body>
</html>

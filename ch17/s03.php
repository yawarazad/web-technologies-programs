<?php
declare(strict_types=1);
const FOLDER = __DIR__ . '/uploads';
const MAX_SIZE = 1024 * 1024;

function saveImage(array $file): void
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        throw new RuntimeException('Select a picture.');
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > MAX_SIZE) {
        throw new RuntimeException('The picture is larger than 1 MB.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The picture was not received. Try again.');
    }
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extension = match ($type) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        default => throw new RuntimeException(
            'Only JPEG, PNG and WebP pictures are accepted.'),
    };
    $name = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], FOLDER . '/' . $name)) {
        throw new RuntimeException('The picture could not be stored.');
    }
}

$message = isset($_GET['stored']) ? 'The picture has been stored.' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $file = $_FILES['photo'] ?? null;
        if ($file === null || is_array($file['error'])) {
            throw new RuntimeException('Send one picture of at most 1 MB.');
        }
        saveImage($file);
        header('Location: s03.php?stored=1', true, 303);
        exit;
    } catch (RuntimeException $error) {
        $message = $error->getMessage();
        http_response_code(422);
    }
}
$pictures = preg_grep('/^[0-9a-f]{32}\.(jpg|png|webp)$/', scandir(FOLDER));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Photos</title>
</head>
<body>
  <h1>Photos</h1>
  <form method="post" action="s03.php" enctype="multipart/form-data">
    <label>Photo: <input type="file" name="photo"
      accept="image/jpeg,image/png,image/webp"></label>
    <button>Upload</button>
  </form>
  <p role="status"><?= htmlspecialchars($message) ?></p>
<?php foreach ($pictures as $picture): ?>
  <img src="uploads/<?= $picture ?>" alt="Uploaded picture" width="160">
<?php endforeach; ?>
</body>
</html>

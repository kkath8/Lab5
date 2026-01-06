<?php
$result = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filename = trim($_POST['filename'] ?? '');
    $text = $_POST['text'] ?? '';
    $action = $_POST['action'] ?? '';

    if ($filename === '') {
        $result = 'Please enter a file name.';
    } else {
        $baseDir = __DIR__ . '/files';
        $filepath = $baseDir . '/' . basename($filename);

        if (!is_dir($baseDir)) {
            mkdir($baseDir, 0777, true);
        }

        if ($action === 'create') {
            $handle = fopen($filepath, 'w');
            if ($handle) {
                fwrite($handle, $text);
                fclose($handle);
                $result = 'File created or overwritten successfully.';
            } else {
                $result = 'Error: Cannot open file for writing.';
            }

        } elseif ($action === 'append') {
            $handle = fopen($filepath, 'a');
            if ($handle) {
                fwrite($handle, $text . PHP_EOL);
                fclose($handle);
                $result = 'Text appended successfully.';
            } else {
                $result = 'Error: Cannot open file for appending.';
            }

        } elseif ($action === 'view') {
            if (file_exists($filepath)) {
                $handle = fopen($filepath, 'r');
                if ($handle) {
                    $size = filesize($filepath);
                    $content = $size > 0 ? fread($handle, $size) : '';
                    fclose($handle);
                    $result = 'File contents loaded.';
                } else {
                    $result = 'Error: Cannot open file for reading.';
                }
            } else {
                $result = 'File does not exist.';
            }

        } elseif ($action === 'delete') {
            if (file_exists($filepath)) {
                if (unlink($filepath)) {
                    $result = 'File deleted successfully.';
                    $content = '';
                } else {
                    $result = 'Error: File cannot be deleted.';
                }
            } else {
                $result = 'File does not exist.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Mini File Manager</title>

<style>
:root {
    --bg-gradient: linear-gradient(-45deg, #1d2671, #c33764, #ff6f61, #ffc371);
    --card-bg: rgba(15, 23, 42, 0.92);
    --accent: #38bdf8;
    --danger: #f97373;
    --success: #34d399;
    --info: #60a5fa;
    --border-subtle: rgba(148,163,184,0.4);
    --text-main: #e5e7eb;
    --text-muted: #9ca3af;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    min-height: 100vh;
    background: var(--bg-gradient);
    background-size: 400% 400%;
    animation: bgShift 18s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 24px 12px;
    color: var(--text-main);
}

@keyframes bgShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.fm-container {
    width: 100%;
    max-width: 780px;
    background: var(--card-bg);
    border-radius: 18px;
    border: 1px solid rgba(148,163,184,0.5);
    box-shadow: 0 20px 45px rgba(15,23,42,0.8);
    padding: 20px 22px;
}

.fm-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 14px;
}

.fm-subtitle {
    font-size: 0.8rem;
    color: var(--text-muted);
}

.fm-message {
    margin-bottom: 14px;
    padding: 10px;
    border-radius: 10px;
    font-size: 0.88rem;
}

.fm-message.success {
    background: rgba(22,163,74,0.16);
    border: 1px solid rgba(22,163,74,0.6);
}

.fm-message.error {
    background: rgba(248,113,113,0.16);
    border: 1px solid rgba(248,113,113,0.6);
}

.fm-message.info {
    background: rgba(59,130,246,0.16);
    border: 1px solid rgba(59,130,246,0.6);
}

.fm-form-row {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 12px;
}

.fm-group label {
    font-size: 0.8rem;
    color: var(--text-muted);
}

.fm-group input,
.fm-group textarea {
    width: 100%;
    padding: 8px;
    margin-top: 4px;
    border-radius: 8px;
    border: 1px solid var(--border-subtle);
    background: rgba(15,23,42,0.7);
    color: var(--text-main);
}

.fm-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
    flex-wrap: wrap;
}

.btn {
    padding: 8px 14px;
    border-radius: 999px;
    border: none;
    cursor: pointer;
    font-weight: 600;
}

.btn-primary { background: #38bdf8; }
.btn-secondary { background: #34d399; }
.btn-info { background: #a855f7; }
.btn-danger { background: #f97373; }

.fm-output {
    margin-top: 16px;
}

.fm-output pre {
    background: rgba(15,23,42,0.9);
    padding: 12px;
    border-radius: 10px;
    max-height: 220px;
    overflow: auto;
}
</style>
</head>

<body>

<div class="fm-container">
    <div class="fm-header">
        <div>
            <h1>File Manager</h1>
            <div class="fm-subtitle">PHP File Handling</div>
        </div>
    </div>

    <?php if ($result !== ''): ?>
        <?php
            $msgClass = 'info';
            $msgTitle = 'Information';

            if (stripos($result, 'error') !== false) {
                $msgClass = 'error';
                $msgTitle = 'Error';
            } elseif (stripos($result, 'success') !== false || stripos($result, 'loaded') !== false) {
                $msgClass = 'success';
                $msgTitle = 'Success';
            }
        ?>
        <div class="fm-message <?php echo $msgClass; ?>">
            <strong><?php echo $msgTitle; ?>:</strong>
            <?php echo htmlspecialchars($result); ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="fm-form-row">
            <div class="fm-group">
                <label>File Name</label>
                <input type="text" name="filename" placeholder="example.txt"
                       value="<?php echo isset($_POST['filename']) ? htmlspecialchars($_POST['filename']) : ''; ?>" required>
            </div>

            <div class="fm-group">
                <label>Text Content</label>
                <textarea name="text"><?php
                    echo isset($_POST['text']) ? htmlspecialchars($_POST['text']) : '';
                ?></textarea>
            </div>
        </div>

        <div class="fm-actions">
            <button class="btn btn-primary" name="action" value="create">Create / Overwrite</button>
            <button class="btn btn-secondary" name="action" value="append">Append</button>
            <button class="btn btn-info" name="action" value="view">View</button>
            <button class="btn btn-danger" name="action" value="delete"
                    onclick="return confirm('Delete this file?')">Delete</button>
        </div>
    </form>

    <div class="fm-output">
        <h3>File Contents</h3>
        <pre><?php echo $content === '' ? 'No content to display.' : htmlspecialchars($content); ?></pre>
    </div>
</div>

</body>
</html>

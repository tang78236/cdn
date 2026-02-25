<?php
// 文件上传目录
$targetDir = $_POST["directory"]."/";
$targetFile = $targetDir . basename($_FILES["file"]["name"]);

// 递归删除文件夹内的所有文件和子文件夹
function deleteDirectoryRecursive($dirPath) {
    if (!is_dir($dirPath)) {
        return false;
    }

    // 打开目录
    $dir = opendir($dirPath);

    // 遍历目录中的所有文件和子目录
    while (($item = readdir($dir)) !== false) {
        // 跳过当前目录和上级目录
        if ($item == "." || $item == "..") {
            continue;
        }

        // 构建完整的文件或子目录路径
        $path = $dirPath . "/" . $item;

        // 如果是文件，删除文件
        if (is_file($path)) {
            if (!unlink($path)) {
                closedir($dir);
                return false;
            }
        } elseif (is_dir($path)) {
            // 如果是目录，递归删除
            if (!deleteDirectoryRecursive($path)) {
                closedir($dir);
                return false;
            }
        }
    }

    // 关闭目录
    closedir($dir);

    // 删除空目录
    if (!rmdir($dirPath)) {
        return false;
    }

    return true;
}

if($_POST["removeDir"] == 1){
// 检查文件是否已存在
	if (deleteDirectoryRecursive($targetDir)) {
		// 尝试删除文件
		echo "文件夹删除失败: " . $targetDir;
	}
}else{
	// 创建文件夹
	if(!is_dir($targetDir)){
		if (mkdir($targetDir, 0777, true)) {
			echo "文件夹创建成功: " . $targetDir;
		} else {
			echo "文件夹创建失败: " . $targetDir;
		}
	}
	// 检查文件是否已存在
	if (file_exists($targetFile)) {
		// 尝试删除文件
		if (!unlink($targetFile)) {
			echo "文件删除失败: " . $targetFile;
			exit;
		}
	}
	// 检查文件大小（可选）
	if ($_FILES["file"]["size"] > 50000000) {
		echo "抱歉，文件太大.";
		exit;
	}

	// 允许的文件格式（可选）
	$fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
	if ($_FILES["file"]["name"] != "OutputCache" && $fileType != "report"&& $fileType != "version"&& $fileType != "manifest" && $fileType != "json" && $fileType != "bytes" && $fileType != "hash" && $fileType != "bundle") {
		echo "抱歉，只允许 OutputCache,report,version,manifest,json, bytes, hash & bundle 文件.";
		exit;
	}

	// 尝试将文件移动到目标目录
	if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
		echo "文件 " . htmlspecialchars(basename($_FILES["file"]["name"])) . " 已上传.";
	} else {
		echo "抱歉，上传文件时发生错误.";
	}
}
?>
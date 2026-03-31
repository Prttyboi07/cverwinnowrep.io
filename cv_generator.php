<?php
session_start();

if (!isset($_POST['submit'])) {
    header("Location: index.php");
    exit();
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Invalid CSRF Token");
}

$profileImage = '';
$folder = "uploads/";
if (!is_dir($folder)) mkdir($folder, 0777, true);


if (isset($_FILES['profile']) && $_FILES['profile']['error'] == 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION));
    
    if (in_array($ext, $allowed)) {
        $newName = uniqid() . "." . $ext;
        $path = $folder . $newName;
        if (move_uploaded_file($_FILES['profile']['tmp_name'], $path)) {
            $profileImage = $path;
        }
    }
}


$name       = htmlspecialchars($_POST['name']);
$email      = htmlspecialchars($_POST['email']);
$phone      = htmlspecialchars($_POST['phone']);
$age        = htmlspecialchars($_POST['age']);
$about      = htmlspecialchars($_POST['about']);
$education  = htmlspecialchars($_POST['education']);
$experience = htmlspecialchars($_POST['experience']);
$skills     = htmlspecialchars($_POST['skills']);
$hobbies    = htmlspecialchars($_POST['hobbies']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $name; ?> - CV</title>
    <style>
        * { 
            margin:0; 
            padding:0; 
            box-sizing:border-box; 
        }
        body { 
            font-family: Arial, sans-serif;
            background: #000000 100%; 
            padding-bottom: 50px; 
        }
        
        .cv-container { 
            max-width: 800px; 
            margin: 40px auto; 
            box-shadow: 0 0 20px rgba(0,0,0,0.1); 
        }
        .cv { 
            display: flex; 
            background: white; 
            min-height: 1000px; 
        }

        .sidebar { 
            width: 50%; 
            background: #0b6e3c; 
            color: white; 
            padding: 30px 20px; }
            
        .profile-pic { 
            width: 300px; height: 300px; 
            border-radius: 2%; background: #fff; 
            margin: 0 auto 20px; overflow: hidden; 
            
        }
        .profile-pic img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }
        
        .sidebar h3 { 
            margin-top: 30px; 
            border-bottom: 2px solid #2ecc71; 
            padding-bottom: 5px; font-size: 16px; 
        }
        .sidebar p { 
            margin-top: 10px; 
            font-size: 14px; 
            word-wrap: break-word; 
        }
        .main { 
            width: 70%; 
            padding: 40px; 
        }
        .main h1 { 
            font-size: 40px; 
            color: #333; 
            margin-bottom: 10px; 
            text-transform: uppercase; 
        }
        .section { 
            margin-top: 30px; 
        }
        .section h2 { 
            border-bottom: 2px solid #0b6e3c; 
            color: #0b6e3c; 
            padding-bottom: 5px; 
            margin-bottom: 15px; 
            font-size: 20px; 
        }
        .section p { 
            line-height: 1.6; 
            color: #444; 
        }
        .skills span { 
            display: inline-block; 
            background: #0b6e3c; 
            color: white; 
            padding: 5px 12px; 
            margin: 4px; 
            border-radius: 20px; 
            font-size: 13px;
        }
        .back-nav { 
            text-align: center; 
            margin-top: 30px; 
        }
        .btn-print { 
            padding: 10px 20px; 
            background: #333; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
        }
        
        @media print { 
            .back-nav 
                { display: none; } 
            body
                { background: white; }
            .cv-container{ 
                margin: 0; 
                box-shadow: none;} 
        }
    </style>
</head>
<body>

<div class="cv-container">
    <div class="cv">
        <div class="sidebar">
            <div class="profile-pic">
                <?php if($profileImage): ?>
                    <img src="<?php echo $profileImage; ?>" alt="Profile">
                <?php else: ?>
                    <div style="padding: 50px 10px; color: #999; text-align: center;">No Image</div>
                <?php endif; ?>
            </div>

            <h3>CONTACT</h3>
            <p>📞 <?php echo $phone; ?></p>
            <p>✉️ <?php echo $email; ?></p>
            <p>🎂 <?php echo $age; ?> Years Old</p>

            <h3>LANGUAGES</h3>
            <p>English</p>
            <p>Filipino</p>

            <?php if($hobbies): ?>
                <h3>HOBBIES</h3>
                <p><?php echo $hobbies; ?></p>
            <?php endif; ?>
        </div>

        <div class="main">
            <h1><?php echo $name; ?></h1>

            <?php if($about): ?>
            <div class="section">
                <h2>ABOUT ME</h2>
                <p><?php echo nl2br($about); ?></p>
            </div>
            <?php endif; ?>

            <?php if($education): ?>
            <div class="section">
                <h2>EDUCATION</h2>
                <p><?php echo nl2br($education); ?></p>
            </div>
            <?php endif; ?>

            <?php if($experience): ?>
            <div class="section">
                <h2>EXPERIENCE</h2>
                <p><?php echo nl2br($experience); ?></p>
            </div>
            <?php endif; ?>

            <?php if($skills): ?>
            <div class="section">
                <h2>SKILLS</h2>
                <div class="skills">
                    <?php 
                    $skillArray = explode(',', $skills);
                    foreach($skillArray as $skill): 
                        if(trim($skill) != ''):
                    ?>
                        <span><?php echo trim($skill); ?></span>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="back-nav">
        <a href="index.php" style="text-decoration:none; color:#666; margin-right:20px;">← Edit Info</a>
        <button class="btn-print" onclick="window.print()">Download as PDF / Print</button>
    </div>
</div>

</body>
</html>
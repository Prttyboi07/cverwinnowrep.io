<?php
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Generator - Input</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #3bbe10 0%, #0ca93e 50%, #000000 100%);
            padding: 40px 20px;
            min-height: 100vh;
        }
        .container { 
            max-width: 600px; 
            margin: auto; 
        }
        h2 { 
            color: white; 
            text-align: center; 
            margin-bottom: 20px; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
        }
        .form-card { 
            background: white; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); 
        }
        label { 
            display: block; 
            margin-top: 15px; 
            font-weight: bold; 
            color: #333; 
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        textarea { 
            height: 100px; 
            resize: vertical; 
        }
        button {
            margin-top: 30px;
            padding: 15px;
            width: 100%;
            background: linear-gradient(45deg, #06aa29, #12790a);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.2s;
        }
        button:hover { transform: scale(1.02); }
    </style>
</head>
<body>

<div class="container">
    <h2>CV Generator</h2>
    <div class="form-card">
        <form action="cv_generator.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <label>Full Name</label>
            <input type="text" name="name" placeholder="Juan Dela Cruz" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="juan@example.com" required>

            <label>Phone</label>
            <input type="text" name="phone" placeholder="+63 912 345 6789" required>

            <label>Age</label>
            <input type="number" name="age">

            <label>Profile Picture</label>
            <input type="file" name="profile" accept="image/*">

            <label>About Me</label>
            <textarea name="about" placeholder="Briefly describe yourself..."></textarea>

            <label>Education</label>
            <textarea name="education" placeholder="University Name, Degree, Year"></textarea>

            <label>Experience</label>
            <textarea name="experience" placeholder="Job Title, Company, Years"></textarea>

            <label>Skills (comma separated)</label>
            <textarea name="skills" placeholder="PHP, JavaScript, Graphic Design"></textarea>

            <label>Hobbies</label>
            <input type="text" name="hobbies" placeholder="Reading, Coding, Travel">

            <button type="submit" name="submit">Generate CV</button>
        </form>
    </div>
</div>

</body>
</html>
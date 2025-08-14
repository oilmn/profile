<?php
require 'db.php';
$url = $_GET['url'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE unique_url = ?');
$stmt->execute([$url]);
$user = $stmt->fetch();

if (!$user) {
    die("المستخدم غير موجود");
}

// رابط البروفايل
$profile_url = "http://localhost:8002/profile/profile.php?url=" . $user['unique_url'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title><?= htmlspecialchars($user['full_name']) ?></title>
 <style>
  body {
   font-family: sans-serif;
   background-color: #000;
   color: #fff;
   display: flex;
   flex-direction: column;
   align-items: center;
   min-height: 100vh;
   margin: 0;
   padding: 20px;
  }
  .profile-image {
   width: 100px;
   height: 100px;
   border-radius: 50%;
   background-color: #fff;
   margin-bottom: 20px;
   overflow: hidden;
  }
  .profile-image img {
   width: 100%;
   height: 100%;
   object-fit: cover;
  }
  .username {
   font-size: 1.5em;
   margin-bottom: 10px;
  }
  .bio {
   text-align: center;
   color: #aaa;
   margin-bottom: 20px;
  }
  .links {
   width: 100%;
   max-width: 500px;
  }
  .link-item {
   display: flex;
   align-items: center;
   justify-content: space-between;
   background-color: #222;
   padding: 15px;
   margin-bottom: 10px;
   border-radius: 25px;
   text-decoration: none;
   color: #fff;
  }
  .link-item:hover { background-color: #333; }
  .icon {
   width: 30px;
   height: 30px;
   border-radius: 50%;
   display: flex;
   justify-content: center;
   align-items: center;
   color: #fff;
  }
  .whatsapp { background-color: #25D366; }
  .instagram { background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D); }
  .facebook { background-color: #4267B2; }
  .twitter { background-color: #1DA1F2; }
  .tiktok { background-color: #000; }
  .linkedin { background-color: #0077B5; }
  .cookie-preferences {
   margin-top: 20px;
   color: #888;
   font-size: 0.8em;
  }
  .copy-btn {
    margin-top: 10px;
    background: #444;
    color: #fff;
    padding: 8px 15px;
    border: none;
    border-radius: 20px;
    cursor: pointer;
  }
 </style>
</head>
<body>

 <div class="profile-image">
  <img src="<?= htmlspecialchars($user['profile_image']) ?>" alt="Profile Picture">
 </div>

 <div class="username"><?= htmlspecialchars($user['full_name']) ?></div>
 <div class="bio"><?= htmlspecialchars($user['job_title']) ?></div>

 <div class="links">
    <?php if($user['facebook_link']): ?>
    <a href="<?= $user['facebook_link'] ?>" class="link-item">
      <span>فيسبوك</span>
      <div class="icon facebook"><ion-icon name="logo-facebook"></ion-icon></div>
    </a>
    <?php endif; ?>

    <?php if($user['instagram_link']): ?>
    <a href="<?= $user['instagram_link'] ?>" class="link-item">
      <span>إنستغرام</span>
      <div class="icon instagram"><ion-icon name="logo-instagram"></ion-icon></div>
    </a>
    <?php endif; ?>

    <?php if($user['whatsapp_link']): ?>
    <a href="<?= $user['whatsapp_link'] ?>" class="link-item">
      <span>واتساب</span>
      <div class="icon whatsapp"><ion-icon name="logo-whatsapp"></ion-icon></div>
    </a>
    <?php endif; ?>

    <?php if($user['twitter_link']): ?>
    <a href="<?= $user['twitter_link'] ?>" class="link-item">
      <span>تويتر</span>
      <div class="icon twitter"><ion-icon name="logo-twitter"></ion-icon></div>
    </a>
    <?php endif; ?>

    <?php if($user['tiktok_link']): ?>
    <a href="<?= $user['tiktok_link'] ?>" class="link-item">
      <span>تيكتوك</span>
      <div class="icon tiktok"><ion-icon name="logo-tiktok"></ion-icon></div>
    </a>
    <?php endif; ?>

    <?php if($user['linkedin_link']): ?>
    <a href="<?= $user['linkedin_link'] ?>" class="link-item">
      <span>لينكدإن</span>
      <div class="icon linkedin"><ion-icon name="logo-linkedin"></ion-icon></div>
    </a>
    <?php endif; ?>

    <?php if($user['phone_number']): ?>
    <a href="tel:<?= $user['phone_number'] ?>" class="link-item">
      <span><?= $user['phone_number'] ?></span>
      <div class="icon email"><ion-icon name="call-outline"></ion-icon></div>
    </a>
    <?php endif; ?>
 </div>

 <button class="copy-btn" onclick="copyProfileLink()">📋 نسخ رابط الصفحة</button>

 <div class="cookie-preferences">صفحة شخصية ©2025</div>

 <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
 <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
 <script>
 function copyProfileLink() {
    let profileUrl = "<?= htmlspecialchars($profile_url) ?>";
    navigator.clipboard.writeText(profileUrl).then(() => {
        alert("✅ تم نسخ الرابط!");
    }).catch(() => {
        alert("❌ لم يتم النسخ، جرب مرة أخرى");
    });
 }
 </script>
</body>
</html>
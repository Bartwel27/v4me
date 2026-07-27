<?php
  require "../dologin.php";
  require "../assets/php/config.php";
  require "../assets/php/rate_limit.php";

  if (empty($_SESSION["email"])) {
    _innerhtml("Your Session expired, Login again", "../");
    exit;
  }

    if(!in_array($_SESSION["email"], $allowedUsers)){
      header("Location: index.php");
    exit;
  }
  

  $getuserdata_stmt = mysqli_stmt_init($connect);
  $getuserdata_sql = "select * from users where email_address = ?";
  if (mysqli_stmt_prepare($getuserdata_stmt,$getuserdata_sql)):
    if (mysqli_stmt_bind_param($getuserdata_stmt,"s",$_SESSION["email"])):
      if (mysqli_stmt_execute($getuserdata_stmt)):
        $getuserdata_result = mysqli_stmt_get_result($getuserdata_stmt);
        $getuserdata_fetch = mysqli_fetch_assoc($getuserdata_result);
        if (mysqli_num_rows($getuserdata_result) == 0):
          session_destroy();
          _innerjs("index.php","Your account has been reseted or deleted, try again");
          exit;
        endif;
        $_SESSION["user_id"] = $getuserdata_fetch["user_id"];
        $_SESSION["first_name"] = $getuserdata_fetch["first_name"];
        $_SESSION["last_name"] = $getuserdata_fetch["last_name"];
        $_SESSION["email"];
        $_SESSION["phone_number"] = $getuserdata_fetch["phone_number"];
        $_SESSION["isAgreed"] = $getuserdata_fetch["isAgreed"];
        if ($_SESSION["isAgreed"] != "1"):
          session_destroy();
          _innerjs("index.php","You did not agree to the T's and C's, your session will be erased now");
          exit;
        endif;
      endif;
    endif;
  endif;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=APP_NAME?> | Management-</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="../assets/css/vote.css" rel="stylesheet">
</head>
<body>

<div class="device">
  <div class="screen">  
    <div class="topbar">
      <div class="back-row">
        <a class="back-btn" href="index.php">&larr;</a>
        <div class="eyebrow">Admin only</div>
      </div>
      <h1>Manage <em>categories</em></h1>
      <div class="sub">Add new categories and nominees. Only visible to <?=$_SESSION["email"]?></div>
    </div>

    <div class="scroll">
      <div class="section-label">Add a category</div>
      <!-- Replace the empty action with your PHP handler, e.g. action="add_category.php" -->
       <?php
        if (isset($_POST["add_category"])) {
            $cat_name = trim($_POST["category_name"]);
            $cat_desc = trim($_POST["category_desc"]);
            $cat_mono = trim($_POST["category_mono"]);

            if (!empty($cat_name) && !empty($cat_desc) && !empty($cat_mono)) {
              if (strlen($cat_mono) < 4) {
                $stmt_cat_insert = mysqli_stmt_init($connect);
                $sql_cat_insert = "insert into categories (`cat_name`,`cat_desc`,`cat_tag`) values (?,?,?)";
                if (mysqli_stmt_prepare($stmt_cat_insert,$sql_cat_insert)) {
                    if (mysqli_stmt_bind_param($stmt_cat_insert,"sss",$cat_name,$cat_desc,$cat_mono)) {
                        if (mysqli_stmt_execute($stmt_cat_insert)) {
                            _innerjs("manage.php","<b>{$cat_name}</b> was Added Successfully");
                            mysqli_stmt_close($stmt_cat_insert);
                        }
                    }
                }
              } else {_innerjs("manage.php","Tag name should not be more than 3 letters");}
            } else {_innerjs("manage.php","No field should be empty");}

        }
       ?>
      <form action="manage.php" method="post">
        <div style="padding:0 20px; display:flex; flex-direction:column; gap:10px;">
          <input type="text" name="category_name" placeholder="Category name (e.g. Best Dressed)" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="category_desc" placeholder="Short description" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="category_mono" placeholder="Two-letter tag (e.g. BD)" maxlength="2" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
        </div>
        <div style="padding:14px 20px 4px;">
          <button type="submit" name="add_category" class="modal-btn">Add category</button>
        </div>
      </form>

      <div class="cat-divider" style="margin-top:10px;"></div>
        <?php
            if (isset($_POST["add_nominee"])) {
                $cand_cat = trim($_POST['nominee_category']);

                $qget = mysqli_query($connect, "select cat_id, cat_name from categories where cat_id = '{$cand_cat}' limit 1");
                $qgetF = mysqli_fetch_assoc($qget);
                
                $cand_cat_name = $qgetF["cat_name"];
                $cand_cat_id = $qgetF["cat_id"];
                $cand_name = trim($_POST['nominee_name']);
                $cand_role = (("nominee" != "nominee") ? "nominee" : "nominee");

                $stmt_cand_insert = mysqli_stmt_init($connect);
                $sql_cand_insert = "insert into candidates (`cand_cat_name`,`cand_cat_id`,`cand_name`,`cand_role`) value (?,?,?,?)";
                if (mysqli_stmt_prepare($stmt_cand_insert,$sql_cand_insert )) {
                    if (mysqli_stmt_bind_param($stmt_cand_insert,"ssss",$cand_cat_name, $cand_cat_id, $cand_name, $cand_role)) {
                        if (mysqli_stmt_execute($stmt_cand_insert)) {
                            _innerjs("manage.php","<b>$cand_name</b> Nominee Added to <b>$cand_cat_name</b> Category");
                        }
                    }
                }

                mysqli_close($connect);

                // _innerjs("manage.php","$cand_cat - $cand_cat_name");
            }
        ?>
      <div class="section-label">Add a nominee</div>
      <form action="manage.php" method="post">
        <div style="padding:0 20px; display:flex; flex-direction:column; gap:10px;">
          <!-- Populate this select with your categories via PHP -->
          <select name="nominee_category" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
            <?php 
                $query_catid_catname = mysqli_query($connect,"select cat_id, cat_name from categories order by cat_id desc"); 
                while($fetch_catid_catname = mysqli_fetch_assoc($query_catid_catname)){
                    if(mysqli_num_rows($query_catid_catname)){
            ?>
                    <option value="<?=$fetch_catid_catname["cat_id"]?>"><?=$fetch_catid_catname["cat_name"]?></option>
            <?php
                    }
                }
            ?>
          </select>
          <input type="text" name="nominee_name" placeholder="Nominee full name"style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="nominee_role" disabled value="nominee" placeholder="Relation (e.g. Maid of Honor)"style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
        </div>
        <div style="padding:14px 20px 4px;">
          <button name="add_nominee" class="modal-btn">Add nominee</button>
        </div>
      </form>

      <div class="cat-divider" style="margin-top:10px;"></div>

      <div class="section-label">All categories &amp; nominees</div>
      <!-- One <tr> per category. The nominees for that category are listed inside the second <td>,
           each with its own Edit/Delete link. The third <td> holds Edit/Delete for the category itself.
           Loop the outer <tr> with PHP per category, and the inner .dt-nominee rows per nominee.
           Point the hrefs below at your own edit/delete handlers, e.g.
           edit_category.php?id=1, delete_category.php?id=1, edit_nominee.php?id=1, delete_nominee.php?id=1 -->
      <table class="data-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Nominees</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
            <!-- PART -->
             <?php
                $cc_query = mysqli_query($connect,"select * from categories order by cat_id desc");
                while ($fetch_cat = mysqli_fetch_assoc($cc_query)):
                    if (mysqli_num_rows($cc_query) > 0):


             ?>
            <tr>
                <td class="dt-category"><?=$fetch_cat["cat_name"]?></td>
                <td>
                <div class="dt-nominee-list">
                    <?php 
                        $stmt_getCQ = mysqli_stmt_init($connect);
                        $sql_getCQ = "select cand_id, cand_cat_id, cand_name, cand_role from candidates where cand_cat_id = ?";
                        if (mysqli_stmt_prepare($stmt_getCQ,$sql_getCQ)):
                            if (mysqli_stmt_bind_param($stmt_getCQ,"i", $fetch_cat["cat_id"])):
                                if (mysqli_stmt_execute($stmt_getCQ)):
                                    $result_getCQ = mysqli_stmt_get_result($stmt_getCQ);
                                    while($fetch_getCQ = mysqli_fetch_assoc($result_getCQ)):
                                        if (mysqli_num_rows($result_getCQ)):
                    ?>
                    <div class="dt-nominee">
                    <div class="dt-nominee-main"><span><?=$fetch_getCQ["cand_name"]?></span><span class="dt-role"><?=$fetch_getCQ["cand_role"]?></span></div>
                    <div class="dt-nominee-actions">
                        <a href="edit_nominee.php?id=<?=$fetch_getCQ["cand_id"]?>" class="dt-edit">Edit</a>
                        <a href="delete_nominee.php?id=<?=$fetch_getCQ["cand_id"]?>" class="dt-delete">Delete</a>
                    </div>
                    </div>
                    <?php
                                        endif;
                                    endwhile;
                                endif;
                            endif;
                        endif;
                    ?>
                </div>
                </td>
                <td class="dt-actions">
                <a href="edit_category.php?id=<?=$fetch_cat["cat_id"]?>" class="dt-edit">Edit</a>
                <a href="delete_category.php?id=<?=$fetch_cat["cat_id"]?>" class="dt-delete">Delete</a>
                </td>
            </tr>
                <?php endif; ?>
            <?php endwhile; ?>
            <!-- PART -->

        </tbody>
      </table>

      <div class="cat-divider" style="margin-top:10px;"></div>

      <div class="section-label">Create a user account</div>
      <!-- paid signups happen outside this page - this is for admin-created accounts (comps, staff, manual entries) -->
       <?php
        if (isset($_POST["add_user"])) {
            $u_fn = trim($_POST["user_first_name"]);
            $u_ln = trim($_POST["user_last_name"]);
            $u_em = trim($_POST["user_email"]);
            $u_ph = trim($_POST["user_phone"]);
            $u_pw = $_POST["user_password"];

            if (!empty($u_fn) && !empty($u_ln) && !empty($u_em) && !empty($u_ph) && !empty($u_pw)) {
                $dupe_check = mysqli_query($connect, "select user_id from users where email_address = '{$u_em}' limit 1");
                if (mysqli_num_rows($dupe_check) > 0) {
                    _innerjs("manage.php","<b>{$u_em}</b> is already registered");
                } else {
                    $u_pw_hash = password_hash($u_pw, PASSWORD_DEFAULT);
                    $stmt_user_insert = mysqli_stmt_init($connect);
                    $sql_user_insert = "insert into users (`first_name`,`last_name`,`email_address`,`phone_number`,`password`,`isAgreed`) values (?,?,?,?,?,'1')";
                    if (mysqli_stmt_prepare($stmt_user_insert,$sql_user_insert)) {
                        if (mysqli_stmt_bind_param($stmt_user_insert,"sssss",$u_fn,$u_ln,$u_em,$u_ph,$u_pw_hash)) {
                            if (mysqli_stmt_execute($stmt_user_insert)) {
                                _innerjs("manage.php","Account created for <b>{$u_fn} {$u_ln}</b>");
                                mysqli_stmt_close($stmt_user_insert);
                            }
                        }
                    }
                }
            } else {_innerjs("manage.php","No field should be empty");}
        }
       ?>
      <form action="manage.php" method="post">
        <div style="padding:0 20px; display:flex; flex-direction:column; gap:10px;">
          <input type="text" name="user_first_name" placeholder="First name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="user_last_name" placeholder="Last name" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="email" name="user_email" placeholder="Email address" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="text" name="user_phone" placeholder="Phone number" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
          <input type="password" name="user_password" placeholder="Password" style="border:1px solid var(--line); border-radius:12px; padding:12px 14px; font-family:inherit; font-size:13px; background:#fff;">
        </div>
        <div style="padding:14px 20px 4px;">
          <button name="add_user" class="modal-btn">Create account</button>
        </div>
      </form>

      <div class="cat-divider" style="margin-top:10px;"></div>

      <div class="section-label">All users</div>
      <form action="manage.php" method="get" style="padding:0 20px 10px; display:flex; gap:8px;">
        <input type="text" name="search_email" value="<?=isset($_GET["search_email"]) ? htmlspecialchars($_GET["search_email"]) : ""?>" placeholder="Search by email" style="flex:1; border:1px solid var(--line); border-radius:12px; padding:10px 14px; font-family:inherit; font-size:13px; background:#fff;">
        <button type="submit" class="modal-btn" style="width:auto; padding:10px 18px; margin:0;">Search</button>
      </form>
      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Contact</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
            <!-- PART -->
             <?php
                $search_email = isset($_GET["search_email"]) ? trim($_GET["search_email"]) : "";
                if ($search_email !== "") {
                    $users_query = mysqli_query($connect, "select user_id, first_name, last_name, email_address, phone_number from users where email_address like '%{$search_email}%' order by user_id desc");
                } else {
                    $users_query = mysqli_query($connect, "select user_id, first_name, last_name, email_address, phone_number from users order by user_id desc");
                }
                while ($fetch_user = mysqli_fetch_assoc($users_query)):
                    if (mysqli_num_rows($users_query) > 0):
             ?>
            <tr>
                <td class="dt-category"><?=$fetch_user["first_name"]." ".$fetch_user["last_name"]?></td>
                <td>
                <div class="dt-nominee-list">
                    <div class="dt-nominee">
                    <div class="dt-nominee-main"><span><?=$fetch_user["email_address"]?></span><span class="dt-role"><?=$fetch_user["phone_number"]?></span></div>
                    </div>
                </div>
                </td>
                <td class="dt-actions">
                <a href="edit_user.php?id=<?=$fetch_user["user_id"]?>" class="dt-edit">Edit</a>
                </td>
            </tr>
                <?php endif; ?>
            <?php endwhile; ?>
            <!-- PART -->

        </tbody>
      </table>
    </div>

    <div class="tabbar">
      <a class="tab" href="index.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-4.5-9.5-9C.5 7.5 3 3.5 7 3.5c2 0 3.5 1 5 2.5 1.5-1.5 3-2.5 5-2.5 4 0 6.5 4 4.5 8.5C19 16.5 12 21 12 21z"/></svg>
        <span>Vote</span><div class="dot"></div>
      </a>
      <a class="tab" href="results.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l1.5-7.5h15L21 12M3 12v7a1 1 0 001 1h16a1 1 0 001-1v-7M3 12h18"/></svg>
        <span>Results</span><div class="dot"></div>
      </a>
      <a class="tab" href="guests.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>
        <span>Guests</span><div class="dot"></div>
      </a>
      <a class="tab active" href="manage.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        <span>Manage</span><div class="dot"></div>
      </a>
      <a class="tab" href="payments.php">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
        <span>Payments</span><div class="dot"></div>
      </a>
    </div>
  </div>
</div>

</body>
</html>
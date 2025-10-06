<?php
// --- DATABASE CONNECTION ---
$con = mysqli_connect("localhost", "root", "", "teacher_db");
if (!$con) {
  die("Connection failed: " . mysqli_connect_error());
}

// --- INSERT TEACHER PROFILE ---
if (isset($_POST['Saveprofile'])) {
  $name = $_POST['name'];
  $qualification = $_POST['qualification'];
  $subject = $_POST['subject'];
  $note = $_POST['note'];

  $ins = mysqli_query($con, "INSERT INTO teachers(name, qualification, subject, note)
                             VALUES('$name','$qualification','$subject','$note')");
  if ($ins) {
    echo "<script>alert('Teacher profile added successfully!'); window.location='profile.php';</script>";
  } else {
    echo "Failed: " . mysqli_error($con);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Teacher Profile Manager</title>
  <style>
    :root {
      --bg:#0f1724;
      --card:#0b1020;
      --muted:#9aa4b2;
      --accent:#6ee7b7;
      --glass: rgba(255,255,255,0.03);
      --radius:12px;
      --glass-2: rgba(255,255,255,0.02);
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Inter, sans-serif;
      background: linear-gradient(180deg,#021025 0%, #07132a 100%);
      color: #e6eef6;
      padding: 32px;
    }
    .container { max-width: 1150px; margin: 0 auto; }

    header {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 22px;
    }

    .brand { display: flex; gap: 14px; align-items: center; }
    .logo {
      width: 56px; height: 56px; border-radius: 12px;
      background: linear-gradient(135deg,var(--accent),#60a5fa);
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; color: #032;
      box-shadow: 0 6px 18px rgba(0,0,0,0.5);
    }
    .title h1 { font-size: 18px; margin: 0; }
    .title p { margin: 0; color: var(--muted); font-size: 13px; }

    .btn {
      background: linear-gradient(90deg,var(--accent),#60a5fa);
      color: #062; border: none;
      padding: 10px 14px; border-radius: 10px;
      font-weight: 600; cursor: pointer;
      box-shadow: 0 6px 18px rgba(0,0,0,0.45);
    }

    .main { display: grid; grid-template-columns: 1fr 340px; gap: 26px; }
    .card-grid {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), transparent);
      border-radius: var(--radius);
      padding: 18px;
      box-shadow: 0 6px 30px rgba(2,6,23,0.6);
    }

    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap: 16px; margin-top: 12px; }

    .teacher-card {
      background: linear-gradient(180deg,var(--card), rgba(255,255,255,0.01));
      padding: 14px; border-radius: 12px;
      display: flex; gap: 12px; align-items: center;
      transition: transform .18s ease, box-shadow .18s ease;
      border: 1px solid rgba(255,255,255,0.03);
    }
    .teacher-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(2,8,20,0.6); }

    .avatar {
      width: 64px; height: 64px; border-radius: 12px;
      background: linear-gradient(135deg,#60a5fa,#6ee7b7);
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; color: #003; font-size: 18px;
    }

    .info { flex: 1; }
    .info h3 { margin: 0; font-size: 15px; }
    .meta { color: var(--muted); font-size: 13px; margin-top: 6px; }
    .muted { color: var(--muted); font-size: 13px; }

    aside {
      background: linear-gradient(180deg,rgba(255,255,255,0.02),transparent);
      padding: 18px; border-radius: var(--radius);
      height: fit-content;
      box-shadow: 0 6px 24px rgba(2,6,23,0.45);
    }

    form .field { display: flex; flex-direction: column; margin-bottom: 12px; }
    form label { font-size: 13px; margin-bottom: 6px; color: var(--muted); }
    form input, form textarea {
      padding: 10px; border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.04);
      background: transparent; color: inherit;
      outline: none; font-size: 14px;
    }

    @media (max-width:900px) { .main { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="brand">
        <div class="logo">TP</div>
        <div class="title">
          <h1>Teacher Profile Manager</h1>
          <p>Manage teacher profiles — name, qualification, subject</p>
        </div>
      </div>
    </header>

    <div class="main">
      <section class="card-grid">
        <div class="row" style="display:flex;justify-content:space-between;align-items:center">
          <div>
            <h2 style="margin:0">All Teachers</h2>
            <p class="muted" style="margin:6px 0 0;font-size:13px">Profiles retrieved from the database</p>
          </div>
        </div>

        <div class="grid">
        <?php
        $sel = mysqli_query($con, "SELECT * FROM teachers ORDER BY id DESC");
        if (mysqli_num_rows($sel) > 0) {
          while ($row = mysqli_fetch_assoc($sel)) {
            $initials = strtoupper(substr($row['name'], 0, 2));
            echo "
              <article class='teacher-card'>
                <div class='avatar'>$initials</div>
                <div class='info'>
                  <h3>{$row['name']}</h3>
                  <div class='meta'>{$row['qualification']} • {$row['subject']}</div>
                </div>
                <div class='muted'>{$row['subject']}</div>
              </article>
            ";
          }
        } else {
          echo "<p class='muted'>No teacher profiles found.</p>";
        }
        ?>
        </div>
      </section>

      <aside>
        <label class="section-title">Add New Teacher</label>
        <form action="#" method="post">
          <div class="field">
            <label for="name">Full name</label>
            <input id="name" name="name" placeholder="e.g. Jane Doe" required />
          </div>
          <div class="field">
            <label for="qualification">Qualification</label>
            <input id="qualification" name="qualification" placeholder="e.g. BEd, MSc, PhD" required />
          </div>
          <div class="field">
            <label for="subject">Subject</label>
            <input id="subject" name="subject" placeholder="e.g. Mathematics" required />
          </div>
          <div class="field">
            <label for="note">Short note (optional)</label>
            <textarea id="note" name="note" rows="3" placeholder="Role, class, or short bio"></textarea>
          </div>
          <button type="submit" name="Saveprofile" class="btn">Save Profile</button>
        </form>
      </aside>
    </div>
  </div>
</body>
</html>

<?php
    session_start();
    $_SESSION["user"]="";
    $_SESSION["usertype"]="";
    date_default_timezone_set('Asia/Kolkata');
    $date = date('Y-m-d');
    $_SESSION["date"]=$date;

    include("connection.php");

    $error = '';

    if($_POST){
        $fname=$_SESSION['personal']['fname'];
        $lname=$_SESSION['personal']['lname'];
        $name=$fname." ".$lname;
        $address=$_SESSION['personal']['address'];
        $nic=$_SESSION['personal']['nic'];
        $dob=$_SESSION['personal']['dob'];
        $email=$_POST['newemail'];
        $tele=$_POST['tele'];
        $newpassword=$_POST['newpassword'];
        $cpassword=$_POST['cpassword'];
        
        if ($newpassword==$cpassword){
            $sqlmain= "select * from webuser where email=?;";
            $stmt = $database->prepare($sqlmain);
            $stmt->bind_param("s",$email);
            $stmt->execute();
            $result = $stmt->get_result();
            if($result->num_rows==1){
                $error= 'Already have an account for this email address.';
            }else{
                $database->query("insert into patient(pemail,pname,ppassword, paddress, pnic,pdob,ptel) values('$email','$name','$newpassword','$address','$nic','$dob','$tele');");
                $database->query("insert into webuser values('$email','p')");
                $_SESSION["user"]=$email;
                $_SESSION["usertype"]="p";
                $_SESSION["username"]=$fname;
                header('Location: patient/index.php');
            }
        }else{
            $error= 'Password confirmation error! Please re-confirm password.';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — MedCare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:       #2563eb;
            --primary-dark:  #1d4ed8;
            --primary-light: #dbeafe;
            --accent:        #06b6d4;
            --text-dark:     #0f172a;
            --text-muted:    #64748b;
            --bg:            #ffffff;
            --bg-soft:       #f8fafc;
            --border:        #e2e8f0;
            --error:         #ef4444;
        }

        body {
            min-height: 100vh;
            background-color: var(--bg-soft);
            background-image:
                radial-gradient(ellipse 75% 55% at 75% 5%, rgba(37,99,235,0.10) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 10% 95%, rgba(6,182,212,0.08) 0%, transparent 55%);
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* ── Back to Home ── */
        .back-link {
            position: fixed;
            top: 1.5rem;
            left: 1.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: 0.02em;
            transition: gap 0.2s, opacity 0.2s;
            z-index: 100;
        }
        .back-link svg { transition: transform 0.2s; }
        .back-link:hover { opacity: 0.75; gap: 0.65rem; }
        .back-link:hover svg { transform: translateX(-3px); }

        /* ── Card ── */
        .card {
            background: var(--bg);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow:
                0 2px 4px rgba(0,0,0,0.04),
                0 12px 40px rgba(15,23,42,0.10);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
            animation: fadeUp 0.55s cubic-bezier(0.22,1,0.36,1) both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Card Header ── */
        .card-header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 60%, #3b82f6 100%);
            padding: 2.4rem 2.6rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .card-header::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            border: 40px solid rgba(255,255,255,0.10);
            right: -50px;
            top: -60px;
            pointer-events: none;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.6rem;
        }
        .brand-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.18);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.02em;
        }

        .card-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.85rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
            position: relative;
            z-index: 1;
        }
        .card-header p {
            margin-top: 0.5rem;
            font-size: 0.88rem;
            color: rgba(255,255,255,0.65);
            font-weight: 300;
            position: relative;
            z-index: 1;
        }

        /* ── Card Body ── */
        .card-body {
            padding: 2.2rem 2.6rem 2.4rem;
        }

        .field { margin-bottom: 1.25rem; }

        .field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 0.5rem;
        }

        .field input {
            width: 100%;
            padding: 0.78rem 1rem;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            color: var(--text-dark);
            background: var(--bg-soft);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .field input:focus {
            border-color: var(--primary);
            background: var(--bg);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }

        /* ── Error ── */
        .error-msg {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
            font-size: 0.83rem;
            color: var(--error);
            margin-bottom: 1rem;
            font-weight: 400;
        }

        /* ── Submit ── */
        .btn-create {
            width: 100%;
            padding: 0.88rem;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.97rem;
            font-weight: 500;
            letter-spacing: 0.03em;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 4px 18px rgba(37,99,235,0.30);
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }
        .btn-create:hover {
            opacity: 0.92;
            transform: translateY(-1px);
            box-shadow: 0 7px 24px rgba(37,99,235,0.38);
        }

        /* ── Footer ── */
        .card-footer {
            padding: 0 2.6rem 2.2rem;
            text-align: center;
        }
        .card-footer p {
            font-size: 0.85rem;
            color: var(--text-muted);
        }
        .card-footer a {
            color: var(--primary);
            font-weight: 500;
            text-decoration: none;
        }
        .card-footer a:hover { text-decoration: underline; }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 0 2.6rem 1.6rem;
        }
    </style>
</head>
<body>


<!-- Back to Home -->
<a href="index.html" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6"/>
    </svg>
    Back to Home
</a>

<div class="card">
    <div class="card-header">
        <div class="brand">
            <div class="brand-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.29 1.51 4.04 3 5.5l7 7Z" />
                </svg>
            </div>
            <span class="brand-name">NEPPMS</span>
        </div>
        <h1>Complete Account</h1>
        <p>Create your login credentials</p>
    </div>

    <form action="" method="POST">
        <div class="card-body">
            
            <?php if(!empty($error)): ?>
                <div class="error-msg">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="newemail">Email Address</label>
                <input type="email" id="newemail" name="newemail" placeholder="you@example.com" required>
            </div>

            <div class="field">
                <label for="tele">Mobile Number</label>
                <input type="tel" id="tele" name="tele" placeholder="ex: 0712345678" pattern="[0]{1}[0-9]{9}" required>
            </div>

            <div class="field">
                <label for="newpassword">Create Password</label>
                <input type="password" id="newpassword" name="newpassword" placeholder="••••••••" required>
            </div>

            <div class="field">
                <label for="cpassword">Confirm Password</label>
                <input type="password" id="cpassword" name="cpassword" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-create">
                Sign Up
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </div>
    </form>

    <div class="divider"></div>
    <div class="card-footer">
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

</body>
</html>
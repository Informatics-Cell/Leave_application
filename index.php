<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Application</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ✅ Mobile responsive -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
        }

        .form-box {
            width: 100%;
            max-width: 380px;
            padding: 25px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
            margin: 15px; /* ✅ spacing for mobile edges */
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 20px;
        }

        .row {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #444;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            outline: none;
            transition: border 0.3s;
        }

        input:focus {
            border-color: #6a5acd;
            box-shadow: 0 0 6px rgba(106,90,205,0.3);
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background: #6a5acd;
            color: white;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #483d8b;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        /* ✅ Mobile responsiveness */
        @media (max-width: 480px) {
            .form-box {
                padding: 20px;
                border-radius: 10px;
            }
            h2 {
                font-size: 18px;
            }
            input, .btn {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
    <script>
        function validateForm() {
            let empId = document.getElementById("employee_id").value.trim();
            if (empId === "") {
                alert("⚠️ Please fill Employee ID");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="form-box">
        <h2>Leave Application</h2>
        <form method="get" action="apply_leave.php" onsubmit="return validateForm()">
            <div class="row">
                <label>Employee ID</label>
                <input type="text" id="employee_id" name="employee_id" required>
            </div>
            <button type="submit" class="btn">Proceed</button>
        </form>
    </div>
</body>
</html>

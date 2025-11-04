<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");

if(isset($_POST['btn_submit']))
{
    $content=$_POST['txt_content'];
    $insQry="insert into tbl_feedback(feedback_content,user_id,doctor_id,medicalshop_id)values('".$content."','".$_SESSION['uid']."','".$_SESSION['did']."','".$_SESSION['mid']."')";
    if($con->query($insQry))
    {
        ?>
        <script>
        alert("inserted successfully");
        window.location="Feedback.php";
        </script>
        <?php
    }
}
if(isset($_GET["did"]))
{
    $delQry="delete from tbl_feedback where feedback_id=".$_GET["did"];
    if($con->query($delQry))
    {
        ?>
        <script>
        alert("deleted successfully");
        window.location="Feedback.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Feedback</title>
<style>
/* Feedback page styling */
/* Feedback page styling - polished theme */

.feedback-page {
    min-height: 100vh;
    background-color: #f7f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 3rem 1rem;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    box-sizing: border-box;
}

.feedback-container {
    background: #ffffff;
    width: 100%;
    max-width: 750px;
    border-radius: 12px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    padding: 2.5rem 3rem;
    box-sizing: border-box;
}

.feedback-title {
    font-size: 2rem;
    font-weight: 700;
    color: #222831;
    text-align: center;
    margin-bottom: 2rem;
    position: relative;
}

.feedback-title::after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background: #00adb5;
    margin: 0.75rem auto 0;
    border-radius: 2px;
}

.feedback-form {
    display: flex;
    flex-wrap: wrap;
    gap: 1.2rem;
    margin-bottom: 2.5rem;
    align-items: flex-end;
}

.feedback-input-group {
    flex: 1 1 300px;
    display: flex;
    flex-direction: column;
}

.feedback-label {
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 0.6rem;
    color: #393e46;
}

.feedback-input {
    padding: 0.65rem 1rem;
    border: 2px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.feedback-input:focus {
    border-color: #00adb5;
    box-shadow: 0 0 6px rgba(0,173,181,0.45);
    outline: none;
}

.feedback-submit-wrapper {
    flex: 0 0 auto;
}

.btn-submit-feedback {
    background-color: #00adb5;
    border: none;
    color: #fff;
    font-weight: 700;
    padding: 0.9rem 2.5rem;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease, transform 0.15s ease;
}

.btn-submit-feedback:hover,
.btn-submit-feedback:focus {
    background-color: #008a94;
    transform: translateY(-2px);
}

.feedback-table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

.feedback-table th,
.feedback-table td {
    padding: 0.85rem 1rem;
    text-align: left;
    font-size: 0.95rem;
}

.feedback-table th {
    background-color: #00adb5;
    color: #fff;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.feedback-table tbody tr {
    transition: background-color 0.25s ease;
}

.feedback-table tbody tr:nth-child(even) {
    background-color: #f7f9fa;
}

.feedback-table tbody tr:hover {
    background-color: #eefdfd;
}

.feedback-action-link {
    color: #ff4b5c;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.25s ease;
}

.feedback-action-link:hover,
.feedback-action-link:focus {
    color: #d93a4e;
}

/* Responsive */
@media (max-width: 600px) {
    .feedback-form {
        flex-direction: column;
        align-items: stretch;
    }
    .feedback-submit-wrapper {
        display: flex;
        justify-content: center;
    }
    .btn-submit-feedback {
        width: 100%;
    }
}

</style>
</head>
<body>
<div class="feedback-page">
    <div class="feedback-container">
        <h1 class="feedback-title">Feedback</h1>
        <form id="form1" name="form1" method="post" action="" class="feedback-form" novalidate>
            <div class="feedback-input-group">
                <label for="txt_content" class="feedback-label">Feedback Content</label>
                <input required type="text" name="txt_content" id="txt_content" class="feedback-input" required />
            </div>
            <div class="feedback-submit-wrapper">
                <button type="submit" name="btn_submit" id="btn_submit" class="btn-submit-feedback">Submit</button>
            </div>
        </form>
        <table class="feedback-table" aria-label="Feedback list">
            <thead>
                <tr>
                    <th>SNO</th>
                    <th>Content</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $selQry="select * from tbl_feedback where user_id='".$_SESSION['uid']."'";
                $result=$con->query($selQry);
                $i=0;
                while($data=$result->fetch_assoc())
                {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo htmlspecialchars($data['feedback_content'])?></td>
                    <td><a href="Feedback.php?did=<?php echo $data["feedback_id"]?>" class="feedback-action-link" onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</a></td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
<?php
include("Foot.php");
?>

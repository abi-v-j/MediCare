<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");

if (isset($_POST["btn_submit"])) {
  $Subject = $_POST["txt_subject"];
  $Complaint = $_POST["txt_complaint"];
  $insQry = "insert into tbl_complaint(complaint_subject,complaint_details,user_id)values('" . $Subject . "','" . $Complaint . "','" . $_SESSION["uid"] . "')";
  if ($con->query($insQry)) {
    ?>
    <script>alert("Inserted successfully");</script>
    <?php
  }
}
if (isset($_GET["did"])) {
  $delQry = "delete from tbl_complaint where complaint_id=" . $_GET["did"];
  if ($con->query($delQry)) {
    ?>
    <script>
      alert("Deleted successfully");
      window.location = "PostComplaint.php";
    </script>
    <?php
  }
}
?>

<!DOCTYPE html
  PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Post Complaint</title>

  <style>
    /* Complaint Page Styling */
    .complaint-page {
      display: flex;
      justify-content: center;
      padding: 3rem 1rem;
      background: #f7f9fa;
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .complaint-container {
      width: 100%;
      max-width: 850px;
      background: #fff;
      padding: 2rem;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .complaint-title {
      text-align: center;
      font-size: 2rem;
      font-weight: 700;
      color: #222831;
      margin-bottom: 1.8rem;
    }

    .complaint-form table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 1.5rem;
    }

    .complaint-form td {
      padding: 0.8rem;
      font-size: 1rem;
      color: #393e46;
    }

    .complaint-form input[type="text"],
    .complaint-form textarea {
      width: 100%;
      padding: 0.65rem;
      font-size: 1rem;
      border: 2px solid #ccc;
      border-radius: 8px;
      transition: border-color 0.25s ease, box-shadow 0.25s ease;
      box-sizing: border-box;
    }

    .complaint-form input[type="text"]:focus,
    .complaint-form textarea:focus {
      border-color: #00adb5;
      box-shadow: 0 0 6px rgba(0, 173, 181, 0.4);
      outline: none;
    }

    .complaint-form input[type="submit"] {
      padding: 0.7rem 1.5rem;
      font-size: 1rem;
      border-radius: 8px;
      border: none;
      margin: 0 0.5rem;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    #btn_submit {
      background-color: #00adb5;
      color: #fff;
    }

    #btn_submit:hover {
      background-color: #008a94;
    }

    #btn_submit2 {
      background-color: #eeeeee;
      color: #222831;
      border: 2px solid #ccc;
    }

    #btn_submit2:hover {
      background-color: #dddddd;
    }

    /* Complaints List */
    .complaint-table {
      width: 100%;
      border-collapse: collapse;
    }

    .complaint-table th,
    .complaint-table td {
      padding: 0.8rem;
      text-align: center;
      border-bottom: 1px solid #e0e0e0;
    }

    .complaint-table th {
      background-color: #00adb5;
      color: #fff;
      font-weight: 600;
      text-transform: uppercase;
    }

    .complaint-table tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .complaint-table a {
      display: inline-block;
      padding: 0.4rem 0.9rem;
      background-color: #ff4b5c;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-size: 0.9rem;
      transition: background-color 0.3s ease;
    }

    .complaint-table a:hover {
      background-color: #d93746;
    }
  </style>
</head>

<body>
  <div class="complaint-page">
    <div class="complaint-container">
      <h1 class="complaint-title">Post Complaint</h1>

      <form id="form1" name="form1" method="post" action="" class="complaint-form">
        <table>
          <tr>
            <td>Subject</td>
            <td><input required type="text" name="txt_subject" id="txt_subject" /></td>
          </tr>
          <tr>
            <td>Complaint</td>
            <td><textarea required name="txt_complaint" id="txt_complaint" cols="45" rows="5"></textarea></td>
          </tr>
          <tr>
            <td colspan="2" align="center">
              <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
              <input type="submit" name="btn_submit2" id="btn_submit2" value="Cancel" />
            </td>
          </tr>
        </table>

        <table class="complaint-table">
          <tr>
            <th>Sl. No</th>
            <th>Subject</th>
            <th>Complaint</th>
            <th>Reply</th>
            <th>Action</th>
          </tr>
          <?php
          $selQry = "select * from tbl_complaint  where user_id='" . $_SESSION["uid"] . "'";
          $result = $con->query($selQry);
          $i = 0;
          while ($data = $result->fetch_assoc()) {
            $i++;
            ?>
            <tr>
              <td><?php echo $i ?></td>
              <td><?php echo $data["complaint_subject"] ?></td>
              <td><?php echo $data["complaint_details"] ?></td>
              <td><?php if ($data["complaint_reply"] == "") {
                echo "Not Replied";
              } else {
                echo $data["complaint_reply"];
              } ?></td>
              <td><a href="PostComplaint.php?did=<?php echo $data["complaint_id"] ?>">Delete</a></td>
            </tr>
            <?php
          }
          ?>
        </table>
      </form>
    </div>
  </div>
</body>

</html>

<?php
include("Foot.php");
?>
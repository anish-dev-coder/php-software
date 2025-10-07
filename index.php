<?php
//  connection with database 

$con = mysqli_connect("localhost", "root", "", "php_software") or die("not connected..");
// not showing wornings 
error_reporting(0);

$message = "";
$info = "";
// ================Work on Insert Button==================> 
// check insert button is ckicked or not 
if (isset($_POST['insert'])) {
  // get values form input box 
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $division = $_POST['division'];
  $address = $_POST['address'];
  $gender = $_POST['gen'];
  $languages = $_POST['language'];


  // check values is empty or not 
  if (empty($name) || empty($email) || empty($phone) || empty($division) || empty($address)) {
    $message =  "<p>all input field are Required !</p>";
  } else {
    // ckeck name is character or not (character=true,digit=false,other=false)
    if (!preg_match("/^[a-zA-Z]*$/", $name)) {
      $message =  "<p>name not valid </p>";
    }
    // ckeck email is valid or not (start with character [include @ , .] )
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $message =  "<p>email not valid</p>";
    }
    // ckeck length of mobile number  is 10 
    if (strlen($phone) != 10) {
      $message =  "<p>mobile number not valid</p>";
    }


    // convert language array in string and store values
    $storelang = implode(",", $languages);


    // read all data from database with condition
    $read = "SELECT * FROM operation WHERE email='$email' AND `name`='$name'";
    $rundata = mysqli_query($con, $read);
    $count = mysqli_num_rows($rundata);
    if ($count > 0) {
      $message =  "<p>name and username already exist</p>";
    } else {
      // insert all valid values in database 
      $insert = "INSERT INTO `operation`(`id`, `name`, `email`, `phone`, `division`, `gender`, `languages`, `address`) VALUES ('','$name',' $email','$phone','$division','$gender','$storelang','$address')";
      $run = mysqli_query($con, $insert);
      // display messase 
      if ($run) {
        $message =  "<p>Data Inserted Successfully !</p>";
      } else {
        $message =  "<p>Data Not Inserted !</p>";
      }
    }
  }
}

?>

<!-- ================Work on Read Button==================> -->
<?php
//  check read button clicked or not 
if (isset($_POST['read'])) {
  // get id from inputbox 
  $id = $_POST['id'];

  // check empty or not 
  if (empty($id)) {
    $message =  "<p>Enter ID To Serach!</p>";
  } else {
    // read all data from database with condition
    $read = "SELECT * FROM operation WHERE id=$id";
    $run = mysqli_query($con, $read);
    $count = mysqli_num_rows($run);
    $data = mysqli_fetch_array($run);

    if (!$count > 0) {
      $message =  "<p>Entered ID {$id}  not found</p>";
    }
  }
} ?>
<!-- ================work on Update  button===========> -->

<?php
//  check update button clicked or not 
if (isset($_POST['update'])) {
  // get id from inputbox 
  $id = $_POST['id'];

  // get values form input box 
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $division = $_POST['division'];
  $address = $_POST['address'];
  $gender = $_POST['gen'];
  $languages = $_POST['language'];


  if (empty($id)) {
    $message =  "<p>Enter ID To Update!</p>";
  } else {
    // convert language array in string and store values
    $storelang = implode(",", $languages);
    // update all detail 
    $update = "UPDATE `operation` SET `name`='$name',`email`='$email',`phone`='$phone',`division`='$division',`gender`='$gender',`languages`='$storelang',`address`='$address',`image`='' WHERE id=$id";
    $run = mysqli_query($con, $update);
    if ($run) {
      $message =  "<p>Record is update...</p>";
    } else {
      $message =  "<p>Record is not update...</p>";
    }
  }
}

?>
<!-- ============work on delete button=========> -->
<?php
//  check read button clicked or not 
if (isset($_POST['delete'])) {
  // get id from inputbox 
  $id = $_POST['id'];
  // check empty or not 
  if (empty($id)) {
    $message =  "<p>Enter ID To Delete!</p>";
  } else {
    // read all data from database with condition
    $delete = "DELETE FROM operation WHERE id=$id";
    $run = mysqli_query($con, $delete);
    if ($run) {
      $message = "record delete";
    } else
      $message = "record not  delete"; {
    }
  }
}
?>
<!-- =============HTML CODE===============> -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CRUD SOFTWARE</title>
  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
  <div class="center">
    <form method="POST" enctype="multipart/form-data" autocomplete="off">
      <h2>CRUD OPERATION WITH PHP & MYSQL</h2>
      <!-- dipslay error message on top red  -->
      <div class="message">
        <?php
        echo $message;
        ?>
      </div>
      <div class="row">
        <div class="fields">
          <label>id</label>
          <input type="text" name="id" placeholder="enter ID" value="<?php
                                                                      if (isset($_POST['read']))
                                                                        echo $data['id'];
                                                                      ?>" />
        </div>
        <div class="fields">
          <label>image</label>
          <input type="file" name="image" />
        </div>
      </div>
      <div class="row">
        <div class="fields">
          <label>name</label>
          <input type="text" name="name" placeholder="enter name" value="<?php
                                                                          if (isset($_POST['read']))
                                                                            echo $data['name'];
                                                                          ?>" />
        </div>
        <div class="fields">
          <label>email</label>
          <input type="text" name="email" placeholder="enter email" value="<?php
                                                                            if (isset($_POST['read']))
                                                                              echo $data['email'];
                                                                            ?>" />
        </div>
      </div>
      <div class="fields">
        <label>phone</label>
        <input type="text" name="phone" placeholder="enter phone" value="<?php
                                                                          if (isset($_POST['read']))
                                                                            echo $data['phone'];
                                                                          ?>" />
      </div>
      <div class="fields">
        <label>division</label>
        <select name="division">
          <option value="none">Select Division</option>
          <option value="Arts" <?php
                                if ($data['division'] == 'Arts')
                                  echo 'selected';
                                ?>>Arts</option>
          <option value="Commerce" <?php
                                    if ($data['division'] == 'Commerce')
                                      echo 'selected';
                                    ?>>Commerce</option>
          <option value="Since" <?php
                                if ($data['division'] == 'Since')
                                  echo 'selected';
                                ?>>Scince</option>
        </select>
      </div>

      <div class="fields">
        <label>gender</label>
        <input type="radio" name="gen" value="Male" <?php
                                                    if ($data['gender'] == 'Male') {
                                                      echo "checked";
                                                    }
                                                    ?> />
        <span>Male</span>
        <input type="radio" name="gen" value="Female" <?php
                                                      if ($data['gender'] == 'Female') {
                                                        echo "checked";
                                                      }
                                                      ?> /><span>Female</span>
        <input type="radio" name="gen" value="Other" <?php
                                                      if ($data['gender'] == 'Other') {
                                                        echo "checked";
                                                      }
                                                      ?> /><span>Other</span>
      </div>
      <div class="fields">
        <label>languages</label>
        <input type="checkbox" name="language[]" value="English" <?php
                                                                  $lang = explode(",", $data['languages']);
                                                                  if (in_array('English', $lang)) {
                                                                    echo "checked";
                                                                  }
                                                                  ?> /> <span>English</span>
        <input type="checkbox" name="language[]" value="Hindi" <?php
                                                                $lang = explode(",", $data['languages']);
                                                                if (in_array('Hindi', $lang)) {
                                                                  echo "checked";
                                                                }
                                                                ?> /><span>Hindi</span>
        <input type="checkbox" name="language[]" value="Gujarati" <?php
                                                                  $lang = explode(",", $data['languages']);
                                                                  if (in_array('Gujarati', $lang)) {
                                                                    echo "checked";
                                                                  }
                                                                  ?> /><span>Gujarati</span>
      </div>
      <div class="fields">
        <label>address</label>
        <textarea name="address" rows="2" placeholder="enter address"><?php echo $data['address']; ?></textarea>
      </div>
      <input type="submit" value="INSERT" name="insert" class="btn" style="background: green" />
      <input type="submit" value="READ" name="read" class="btn" style="background: blue" />
      <input type="submit" value="UPDATE" name="update" class="btn" style="background: orange" />
      <input type="submit" value="DELETE" name="delete" class="btn" style="background: red" />
      <input type="reset" value="CLEAR" name="clear" class="btn" style="background: gray" />

    </form>
    <form action="">

      <table border="2" style="margin-top: 1rem;" class="display">
        <h2>Display all data here</h2>

  </div>
  <tr>
    <th>id</th>
    <th>name</th>
    <th>email</th>
    <th>phone</th>
    <th>division</th>
    <th>gender</th>
    <th>languages</th>
  </tr>
  <?php
  $read = "SELECT * FROM operation ";
  $run = mysqli_query($con, $read);
  $count = mysqli_num_rows($run);
  if ($count > 0) {


    while ($data = mysqli_fetch_array($run)) {
  ?>
      <tr>
        <td><?php echo $data['id'] ?></td>
        <td><?php echo $data['name'] ?></td>
        <td><?php echo $data['email'] ?></td>
        <td><?php echo $data['phone'] ?></td>
        <td><?php echo $data['division'] ?></td>
        <td><?php echo $data['gender'] ?></td>
        <td><?php echo $data['languages'] ?></td>
      </tr>
  <?php
    }
  }
  ?>
  </table>
  </form>
  </div>

</body>

</html>
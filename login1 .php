<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login </title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;

    background-size: cover;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }



  .login {
    background-color: #fff;
    padding: 20px;
    border-radius: 20px;
    transition: 1s;
    text-align: center;
  }
  .login:hover{
    box-shadow: 0px 4px 8px rgba(21, 21, 20, 0.395);
  }




  .login label {
    display: block;
    margin-bottom: 30px;
    text-align: left;
  }



  .login input[type="text"],
  .login input[type="password"] {
    width: 80%;
    padding: 10px;
    margin-bottom: 20px;
    position: relative;
    top: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }



  .Radio {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    position: relative;
    top: 20px;
  }



  .Radio label {
    margin-right: 20px;
  }



  .login button[type="submit"] {
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  button{
    position: relative;
    bottom: 10px;
    
  }
</style>
</head>
<body>
  <form action="login.php" method="get">
      <div class="login">
        <h2 style="text-align: center;">Log In</h2>
        <div class="Radio">
          <label>
            <input type="radio" name="selection" value="student" checked> Student
          </label>
          <label>
            <input type="radio" name="selection" value="admin"> Admin
          </label>
        </div>
      
      
      
      <div class="cont" style="position: relative; left: 13px;">
      
            <label>
              Username:
              <input type="text" name="student_name" required>
            </label>
            <label>
              Password:
              <input type="password" name="password" required>
            </label>
      </div>
        <button type="submit">Submit</button>
  </form>



  </div>
</body>
</html>

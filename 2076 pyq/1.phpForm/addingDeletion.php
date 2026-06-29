<!-- Create web form for book search catalog. The form should contain a dropdown defining search type,
  a text box for search keyword, a radio button for download type true or false, 
  now write PHP script to store data from the form into database table and also retrive the results from stored table in a new page. -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Search Catalog</title>
</head>
<body>
  <h2>Book Search Form</h2>
  <form action="" method="post">

    Search Type:
    <select name="searchType">
      <option value="Title">Title</option>
      <option value="Author">Author</option>
      <option value="Publisher">Publisher</option>
    </select>
    <br><br>

    Keyword:<!-- required -->
    <input type="text" name="keyword" placeholder = "Enter keyword">
    <br><br>

    Download:
    <input type="radio" name="download" value="True">True 
    <input type="radio" name="download" value="False">False
    <br><br>

    <input type="submit" name="submit" value="Submit">
  </form>
  <?php
  $conn = mysqli_connect("localhost", "root", "","college");
  if(!$conn){
    die("Connection failed:". mysqli_connect_error());
  } else{
    echo "<br>Connection Success<br>";
  }

  if(isset($_POST['submit'])){
    echo "hello world";
    $search_type = $_POST['searchType'];
    $keyword = $_POST['keyword'];
    $download = isset($_POST['download'])? $_POST['download']: "";

    $sql = "INSERT INTO `book_search2076q1` ( `search_type`, `keyword`, `download`) VALUES ('$search_type', '$keyword', '$download')";

    $result = mysqli_query($conn, $sql);
    echo "<br>";
    echo $result;
    echo "<br>";
  }

  //Display Data
  $sql = "select * from book_search2076q1";
  $result = mysqli_query($conn, $sql);
  // print_r($result);
  // echo $sql;
  if(mysqli_num_rows($result) > 0){
    echo "<table border = '1'>
    <tr>
    <th>Search Type</th>
    <th>Keyword</th>
    <th>Download</th>
    <th>Delete</th>
    </tr>
    ";
    while($row = mysqli_fetch_assoc($result)){
      echo "<tr>
      <td>".$row['search_type']."</td>
      <td>".$row['keyword']."</td>
      <td>{$row['download']}</td> 
      <td><a href = 'extraDelete.php?id=".$row['id']."'>Delete</a></td>
      </tr>     
      ";
    }
    echo "</table>";
  }
  ?>
</body>
</html>
  
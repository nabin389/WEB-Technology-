
  <?php
  $conn = mysqli_connect("localhost", "root", "","college");
  if(!$conn){
    die("Connection failed:". mysqli_connect_error());
  } else{
    echo "<br>Connection Success<br>";
  }

  if(isset($_POST['submit'])){//use required method post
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
    </tr>
    ";
    while($row = mysqli_fetch_assoc($result)){
      echo "<tr>
      <td>".$row['search_type']."</td>
      <td>".$row['keyword']."</td>
      <td>{$row['download']}</td> 
      </tr>     
      ";
    }
    echo "</table>";
  }

  mysqli_close($conn);
  ?>
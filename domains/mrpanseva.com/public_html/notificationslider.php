<?php
require_once ('includes/config.php');
?>

<style>
    #slider-container2 {
      width: 90%;
      margin: auto;
      overflow: hidden;
      position: relative;
    }

    #slider2 {
      width: 500%; /* Five times the width of individual slides */
      display: flex;
      transition: transform 0.5s ease-in-out;
    }

    .slide2 {
      width: 20%;
      flex: 0 0 auto;
    }

    .slideimg {
      width: 100%;
      height: auto;
    }

    #prev2, #next2 {
      cursor: pointer;
      position: absolute;
      top: 50%;
      width: auto;
      padding: 16px;
      margin-top: -22px;
      color: white;
      font-weight: bold;
      font-size: 20px;
      transition: 0.6s ease;
      border-radius: 0 3px 3px 0;
    }

    #prev2 {
      left: 0;
    }

    #next2 {
      right: 0;
      border-radius: 3px 0 0 3px;
    }

    #prev2:hover, #next2:hover {
      background-color: rgba(0, 0, 0, 0.8);
    }
  </style>

<div id="slider-container2">
  <div id="slider2">
<?php 
// Prepare the query
$querys = "SELECT * FROM sliderimg WHERE showstatus = 'Show' AND web_url = '".$_SERVER['HTTP_HOST']."' ORDER BY datetime DESC";
$stmt = $conn->prepare($querys);
$stmt->execute();

// Fetch the data
$total = $stmt->rowCount();
if ($total != 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $imgurl = htmlspecialchars($row['imgurl'], ENT_QUOTES, 'UTF-8');
        $anchorlink = htmlspecialchars($row['anchorlink'], ENT_QUOTES, 'UTF-8');
        if($anchorlink==true){
        ?>
        <div class="slide2"><a href="<?php echo $anchorlink; ?>" target="_naresh"><img class="slideimg" src="<?php echo $imgurl; ?>" title="<?php echo $anchorlink; ?>"></a></div>
        <?php
        }else{
         ?>
        <div class="slide2"><img class="slideimg" src="<?php echo $imgurl; ?>" title="<?php echo $anchorlink; ?>"></div>
        <?php   
        }
    }
}
?>

    <!-- Add more slides as needed -->
  </div>
  <div id="prev2" onclick="prevSlide2()">&#10094;</div>
  <div id="next2" onclick="nextSlide2()">&#10095;</div>
</div>

<script>
  let currentSlide2 = 0;

  function showSlide2(index2) {
    currentSlide2 = index2;
    document.getElementById('slider2').style.transform = 'translateX(' + (-20 * index2) + '%)';
  }

  function nextSlide2() {
    currentSlide2 = (currentSlide2 + 1) % document.querySelectorAll('.slide2').length;
    showSlide2(currentSlide2);
  }

  function prevSlide2() {
    currentSlide2 = (currentSlide2 - 1 + document.querySelectorAll('.slide2').length) % document.querySelectorAll('.slide2').length;
    showSlide2(currentSlide2);
  }

  // Auto slide change every 5 seconds
  setInterval(function() {
    nextSlide2();
  }, 5000);
</script>

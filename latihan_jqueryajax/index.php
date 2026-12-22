<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan JQuery AJAX</title>
  </head>
  <body>
    <h1>JQuery AJAX</h1>
    <div>
      <input type="text" id="search">
      <button id="tombol">Ambil</button><hr>
      <div id="hasil"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
      // request POST ke part.php saat tombol diklik, tanpa reload halaman
      $("#tombol").on("click", function () {
        let keyword = $("#search").val();
        $.ajax({
          url: "part.php",
          type: "POST",
          data: {
            keyword: keyword
          },
          success: function (data) {
            $("#hasil").html(data);
          },
        });
      });
    </script>
  </body>
</html>

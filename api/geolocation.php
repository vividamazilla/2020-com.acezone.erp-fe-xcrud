<?php header('Content-type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html>

<head>
  <script type="text/javascript" src="https://webapi.amap.com/maps?v=1.4.15&key=ff492a1ae8af43a961a0fb082ede6548"></script>
  <script type="text/javascript">
    function initGeolocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(success, fail);
      } else {
        alert("Sorry, your browser does not support geolocation services.");
      }
    }
    var a;

    function success(position) {
      const xhttp = new XMLHttpRequest();
      xhttp.onload = function() {
        document.querySelector('textarea').innerHTML = this.responseURL + '\n\n' + this.response;
      }
      AMap.convertFrom([position.coords.longitude, position.coords.latitude], 'gps', function(status, result) {
        if (result.info === 'ok') {
          var resLnglat = result.locations[0];
          resLnglat
          xhttp.open("GET", "https://restapi.amap.com/v3/geocode/regeo?output=json&key=ff492a1ae8af43a961a0fb082ede6548&radius=1000&extensions=all&location=" + resLnglat[0] + "," + resLnglat[1]);
          xhttp.send();
        }
      });
    }

    function fail() {
      // Could not obtain location
    }
  </script>
</head>

<body onLoad="initGeolocation();" style="margin: 0;">
  <textarea onClick="this.setSelectionRange(0, this.value.length)" style="width:100vw;height:100vh;padding: 0;border: 0;"></textarea>
</body>

</html>
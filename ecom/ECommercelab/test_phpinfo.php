<?php
   if (function_exists('curl_init')) {
       echo "✅ cURL is enabled!<br>";
       echo "cURL version: " . curl_version()['version'];
   } else {
       echo "❌ cURL is NOT enabled";
   }
   ?>
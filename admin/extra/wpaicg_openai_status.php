
<div class="wrap fs-section">
    <h2 class="nav-tab-wrapper">
        <a href="javascript:void(0)" class="nav-tab nav-tab-active">OpenAI API Status</a>
    </h2>
    <div id="poststuff">
        <div id="fs_account">
            <?php
            // get today's date
            $today = date("Y-m-d");

            // Initialize a cURL session
            $ch = curl_init();

            // Set the URL of the RSS feed
            curl_setopt($ch, CURLOPT_URL, 'https://status.openai.com/history.rss');

            // Follow redirects
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

            // Return the response as a string
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Execute the cURL request
            $rss = curl_exec($ch);

            // Close the cURL session
            curl_close($ch);

            // Use the SimpleXML library to parse the RSS feed
            $xml = simplexml_load_string($rss);

            $alert = '<div class="wpaicg-alert-message" style="background-color: red; padding: 10px; color: white;">';
            // Loop through each item in the RSS feed
            foreach ($xml->channel->item as $item) {
                // Extract the title, link and description from the item
                $title = (string)$item->title;
                $link = (string)$item->link;
                $description = (string)$item->description;
                $pubdate = (string)$item->pubDate;
                $date = date("Y-m-d",strtotime($pubdate));
                $time = date("h:i:s A",strtotime($pubdate));
                // check if update is from today
                if($date == $today){
                    $alert .= "<a href='$link' target='_blank'><strong>$title</strong></a> <br> <span style='color:white;'>Published on: $date $time</span> <br> $description <br>";
                }
            }
            $alert .='</div>';
            if($alert !='<div class="wpaicg-alert-message" style="background-color: red; padding: 10px; color: white;"></div>'){
                echo $alert;
            }

            ?>
            <div class="wpaicg-alert mb-5">
            <?php

            // Initialize a cURL session
            $ch = curl_init();

            // Set the URL of the RSS feed
            curl_setopt($ch, CURLOPT_URL, 'https://status.openai.com/history.rss');

            // Follow redirects
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

            // Return the response as a string
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Execute the cURL request
            $rss = curl_exec($ch);

            // Close the cURL session
            curl_close($ch);

            // Use the SimpleXML library to parse the RSS feed
            $xml = simplexml_load_string($rss);

            // Initialize a counter
            $counter = 0;

            // Loop through each item in the RSS feed
            foreach ($xml->channel->item as $item) {
                // Extract the title, link and pubdate from the item
                $title = (string)$item->title;
                $link = (string)$item->link;
                $pubdate = (string)$item->pubDate;
                
                // convert the pubdate to more readable format
                $date = date("F d, Y h:i A",strtotime($pubdate));
                // Display the title as a link to the article
                echo "<a href='$link'>$title</a> <br> <span style='color:gray;'> Published on: $date</span><br>";

                // Increment the counter
                $counter++;

                // Exit the loop when 3 items have been displayed
                if ($counter == 3) {
                    break;
                }
            }

?>
            </div>



        </div>
    </div>
</div>
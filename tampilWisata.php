<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wisata</title>
    <style>
        /* Basic styling to make the table look like the example */
        table {
            width: 50%;
            border-collapse: collapse;
            font-family: sans-serif;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Hasil Decode Data JSON</h2>

    <table>
        <thead>
            <tr>
                <th>KOTA</th>
                <th>LANDMARK</th>
                <th>TARIF</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Function to fetch data from a URL using cURL
            function curl($url){
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                $output = curl_exec($ch);
                
                // Check for cURL errors
                if(curl_errno($ch)){
                    echo '<tr><td colspan="3">cURL Error: ' . curl_error($ch) . '</td></tr>';
                    return false;
                }

                curl_close($ch);
                return $output;
            }

            // URL of your JSON data source
            $url = "http://localhost/praktikumweb/pertemuan_2/getWisata.php";
            
            // Fetch the JSON data
            $send = curl($url);

            if ($send) {
                // Decode the JSON string into a PHP array
                // The 'true' argument converts it into an associative array
                $data = json_decode($send, true);

                // Check if JSON decoding was successful
                if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                    // Loop through each item in the data array
                    foreach($data as $row){
                        // Create a new table row for each record
                        echo "<tr>";
                        // Check for keys before accessing them
                        $kota = isset($row['kota']) ? htmlspecialchars($row['kota']) : 'N/A';
                        $landmark = isset($row['landmark']) ? htmlspecialchars($row['landmark']) : 'N/A';
                        $tarif = isset($row['tarif']) ? htmlspecialchars($row['tarif']) : 'N/A';
                        
                        // Create table data cells for 'kota', 'landmark', and 'tarif'
                        echo "<td>" . $kota . "</td>";
                        echo "<td>" . $landmark . "</td>";
                        echo "<td>" . $tarif . "</td>";
                        // Close the table row
                        echo "</tr>";
                    }
                } else {
                    echo '<tr><td colspan="3">Error decoding JSON data.</td></tr>';
                }
            }
            ?>
        </tbody>
    </table>

</body>
</html>
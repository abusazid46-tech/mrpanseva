<?php 
require_once ('includes/config.php');
/*error_reporting(E_ALL);
ini_set('display_errors',1);*/

// Function to sanitize output
function sanitize_output($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

if (isset($_POST['state_id'])) {
    // Validate and sanitize the input
     $state_id = filter_var($_POST['state_id'], FILTER_SANITIZE_STRING);

    $query = "SELECT DISTINCT `district_name` FROM aocodedetails WHERE state_name = :state_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':state_id', $state_id, PDO::PARAM_STR);

    try {
        $stmt->execute();
        $results = $stmt->fetchAll();
        if ($results) {
            echo '<option value="">Select City</option>';
            foreach ($results as $row) {
                $district_name = sanitize_output($row['district_name']);
                echo '<option value="' . $district_name . '">' . $district_name . '</option>';
            }
        } else {
            echo '<option>No City Found!</option>';
        }
    } catch (PDOException $e) {
        error_log($e->getMessage()); // Log error message
        echo '<option>Query execution failed!</option>';
    }

} elseif (isset($_POST['aucode_id'])) {
    // Validate and sanitize the input
    $aucode_id = filter_var($_POST['aucode_id'], FILTER_SANITIZE_STRING);
    $city_id = filter_var($_POST['city_id'], FILTER_SANITIZE_STRING);

    $query = "SELECT * FROM aocodedetails WHERE state_name = :state_name AND district_name = :district_name";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':state_name', $aucode_id, PDO::PARAM_STR);
    $stmt->bindParam(':district_name', $city_id, PDO::PARAM_STR);

    try {
        $stmt->execute();
        $results = $stmt->fetchAll();
        if ($results) {
            echo '<tr><td>Select</td><td border="1" width="21%" align="center">Ward/Circle/Range/ Commissioner</td><td border="1" align="center" width="70%">Description</td><td align="center" width="10%">Area Code</td><td align="center" width="10%">AO Type</td><td align="center" width="10%">Range Code</td><td align="center" width="10%">AO Number</td></tr>';
            foreach ($results as $row) {
                $id = sanitize_output($row['id']);
                $description = sanitize_output($row['Description']);
                $additional_description = sanitize_output($row['Additional_Description']);
                $area_code = sanitize_output($row['area_code']);
                $aotype = sanitize_output($row['aotype']);
                $rangecode = sanitize_output($row['rangecode']);
                $aocode = sanitize_output($row['aocode']);

                echo '<tr>
                    <td><input type="radio" id="' . $id . '" name="ao_desc" value="' . $id . '" onclick="enableFields(this.value);"></td>
                    <td align="center">' . $description . '</td>
                    <td align="center">' . $additional_description . '</td>
                    <td align="center">' . $area_code . '</td>
                    <td align="center">' . $aotype . '</td>
                    <td align="center">' . $rangecode . '</td>
                    <td align="center">' . $aocode . '</td>
                </tr>';
                echo '<tr>
                    <td style="display:none;"><input type="hidden" id="Tinfc_areaCode' . $id . '" value="' . $area_code . '"></td>
                    <td style="display:none;"><input type="hidden" id="Tinfc_aoType' . $id . '" value="' . $aotype . '"></td>
                    <td style="display:none;"><input type="hidden" id="Tinfc_rangeCode' . $id . '" value="' . $rangecode . '"></td>
                    <td style="display:none;"><input type="hidden" id="Tinfc_aoNum' . $id . '" value="' . $aocode . '"></td>
                </tr>';
            }
        } else {
            echo '<option>No AO Code Found!</option>';
        }
    } catch (PDOException $e) {
        error_log($e->getMessage()); // Log error message
        echo '<option>Query execution failed!</option>';
    }
}
?>

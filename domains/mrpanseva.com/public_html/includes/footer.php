    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
    
    <!-- Main Footer -->
    <footer class="main-footer">
      <div style="text-align-last: center;">
    <strong> &copy; <?php echo date('Y');?> <?php echo $_SERVER['HTTP_HOST']; ?></a> -</strong>
    All rights reserved.
    </div>
  </footer>
</div>

<!-- The javascript plugin to display page loading on top-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js"></script>
<!-- Page specific javascripts-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>


<script src="<?php echo rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>/includes/dashboard/main.js.download"></script>
    
    <script language="JavaScript">
      /**
        * Disable right-click of mouse, F12 key, and save key combinations on page
        */
      window.onload = function() {
        document.addEventListener("contextmenu", function(e){
          e.preventDefault();
        }, false);
        document.addEventListener("keydown", function(e) {
        //document.onkeydown = function(e) {
           // "I" key
          if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
            disabledEvent(e);
          }
          // "J" key
          if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
            disabledEvent(e);
          }
          // "S" key + macOS
          if (e.keyCode == 83 && (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)) {
            disabledEvent(e);
          }
          // "R" key
          if (e.ctrlKey && e.keyCode == 82) {
            disabledEvent(e);
          }
          // "N" key
          if (e.ctrlKey && e.keyCode == 78) {
            disabledEvent(e);
          }
          // "T" key
          if (e.ctrlKey && e.keyCode == 84) {
            disabledEvent(e);
          }
          
    
          // "O" key
          if (e.ctrlKey && e.keyCode == 79) {
            disabledEvent(e);
          }
    
          // "A" key
          if (e.ctrlKey && e.keyCode == 65) {
            disabledEvent(e);
          }
          // "F" key
          if (e.ctrlKey && e.keyCode == 70) {
            disabledEvent(e);
          }
          // "G" key
          if (e.ctrlKey && e.keyCode == 71) {
            disabledEvent(e);
          }
          // "H" key
          if (e.ctrlKey && e.keyCode == 72) {
            disabledEvent(e);
          }
          // "J" key
          if (e.ctrlKey && e.keyCode == 74) {
            disabledEvent(e);
          }
          // "U" key
          if (e.ctrlKey && e.keyCode == 85) {
            disabledEvent(e);
          }
          // "F12" key
          if (event.keyCode == 123) {
            disabledEvent(e);
          }
          if (event.keyCode == 116) {
            disabledEvent(e);
          }
        }, false);
        function disabledEvent(e){
          if (e.stopPropagation){
            e.stopPropagation();
          } else if (window.event){
            window.event.cancelBubble = true;
          }
          e.preventDefault();
          return false;
        }
      };
    </script>
  


<script>
// ================= Aadhaar Validation =================
const d = [
    [0,1,2,3,4,5,6,7,8,9],
    [1,2,3,4,0,6,7,8,9,5],
    [2,3,4,0,1,7,8,9,5,6],
    [3,4,0,1,2,8,9,5,6,7],
    [4,0,1,2,3,9,5,6,7,8],
    [5,9,8,7,6,0,4,3,2,1],
    [6,5,9,8,7,1,0,4,3,2],
    [7,6,5,9,8,2,1,0,4,3],
    [8,7,6,5,9,3,2,1,0,4],
    [9,8,7,6,5,4,3,2,1,0]
];

const p = [
    [0,1,2,3,4,5,6,7,8,9],
    [1,5,7,6,2,8,3,0,9,4],
    [5,8,0,3,7,9,6,1,4,2],
    [8,9,1,6,0,4,3,5,2,7],
    [9,4,5,3,1,2,6,8,7,0],
    [4,2,8,6,5,7,3,9,0,1],
    [2,7,9,3,8,0,6,4,1,5],
    [7,0,4,6,9,1,3,2,5,8]
];

function stringToReversedIntArray(inputtxt) {
    return inputtxt.split('').reverse().map(Number);
}

function isValidAadhaar(inputtxt) {
    let c = 0;
    const myArray = stringToReversedIntArray(inputtxt);
    for (let i = 0; i < myArray.length; i++) {
        c = d[c][p[i % 8][myArray[i]]];
    }
    return c === 0;
}

// ================= Aadhaar =================
function validateAadhaar() {
    const input = document.getElementById('aadhaarNo');
    if (!input) return true; // skip if no field

    const value = input.value.trim();
    if (value === "") return true; // ✅ skip if empty

    const error = document.getElementById('error_app_aadhaar');
    const numbers = /^[2-9]\d{11}$/;

    if (value.length !== 12 || !numbers.test(value) || !isValidAadhaar(value)) {
        if (error) {
            error.textContent = "Invalid Aadhaar number";
            error.style.display = 'block';
        }
        return false;
    }

    if (error) error.style.display = 'none';
    return true;
}

// ================= PAN =================
function validatePAN1() {
    const input = document.getElementById('pan1');
    if (!input || typeof input.value !== "string") return true;

    const pan1 = input.value.trim();
    if (pan1 === "") return true;

    const pan2El = document.getElementById('pan');
    const pan2 = (pan2El && typeof pan2El.value === "string") ? pan2El.value.trim() : "";

    const error = document.getElementById('error_app_pan1');

    if (
        pan1.length !== 10 ||
        pan1.charAt(3).toUpperCase() !== 'P' ||
        !/^[A-Za-z0-9]+$/.test(pan1)
    ) {
        if (error) {
            error.textContent = "Invalid PAN";
            error.style.display = 'block';
        }
        return false;
    }

    if (pan2 && pan1 === pan2) {
        if (error) {
            error.textContent = "PAN must be different";
            error.style.display = 'block';
        }
        return false;
    }

    if (error) error.style.display = 'none';
    return true;
}

// ================= Button Control =================
function disableButtons() {
    document.querySelectorAll('.btn').forEach(btn => btn.disabled = true);
}

function enableButtons() {
    document.querySelectorAll('.btn').forEach(btn => btn.disabled = false);
}

// ================= Main Validator =================
function validateForm() {
    const aadhaarValid = validateAadhaar();
    const panValid = validatePAN1();

    if (aadhaarValid && panValid) {
        enableButtons();
    } else {
        disableButtons();
    }
}

// ================= Init =================
document.addEventListener("DOMContentLoaded", function () {

    const aadhaarInput = document.getElementById('aadhaarNo');
    const panInput = document.getElementById('pan1');

    if (aadhaarInput) {
        aadhaarInput.addEventListener('input', validateForm);
    }

    if (panInput) {
        panInput.addEventListener('input', validateForm);
    }

    // ✅ Initial run (POST data handle karega)
    validateForm();
});
</script>
<?php 
if($current_page == 'pan_card_history.php' || $current_page == 'list_of_pan_card.php' || $current_page == 'list_of_wallet.php' || $current_page == 'list_of_complaint.php' || $current_page == 'list_of_all_complaint.php' || $current_page == 'list_of_users.php' || $current_page == 'list_of_ekyc_pan_card.php' || $current_page == 'list_of_ekyc_pan_card_total.php'){
    
}else{
?>    
<script>
    // Wait for the entire page to load, including images and other resources
    window.onload = function() {
        // First AJAX call
        $.ajax({
            url: '<?php echo rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>/duplicate_record_ban.php',  // URL to the script
            type: 'GET',
            async: true,  // Asynchronous call to avoid blocking the page
            success: function(response) {
                // Check if the current user is blacklisted
                if (response.blacklisted) {
                    // User is blacklisted, redirect to logout page
                    window.location.href = '<?php echo rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>/logout.php'; 
                }
            },
            error: function() {
                console.error('Error occurred while running the duplicate record check.');
            }
        });

        // Second AJAX call
        // Second AJAX call with cache-busting timestamp
let ajaxRequestInProgress = true; // Initial request state as true

// Function to disable all links and buttons
function disableLinksAndButtons() {
    $('a, button').each(function() {
        $(this).addClass('disabled');  // Adds a 'disabled' class
        $(this).attr('disabled', true); // Disables the button
        $(this).on('click.preventDefault', function(e) {
            e.preventDefault();  // Prevents click actions
        });
    });
}

// Function to enable all links and buttons
function enableLinksAndButtons() {
    $('a, button').each(function() {
        $(this).removeClass('disabled'); // Removes the 'disabled' class
        $(this).attr('disabled', false); // Re-enables the button
        $(this).off('click.preventDefault'); // Removes the preventDefault action
    });
}

// AJAX call
$.ajax({
    url: '<?php echo rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>/ekyc_backend_status.php?t=' + new Date().getTime(),
    type: 'GET',
    async: true,
    beforeSend: function() {
        disableLinksAndButtons(); // Disable links and buttons before request
    },
    success: function(response) {
        ajaxRequestInProgress = false; // Set to false when request completes
    },
    error: function() {
        console.error('Error occurred while running the eKYC backend status check.');
    },
    complete: function() {
        enableLinksAndButtons(); // Enable links and buttons after request
    }
});


    }
</script>
<?php

}
?>

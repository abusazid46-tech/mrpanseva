<?php include('includes/header.php'); ?>

<body class="app sidebar-mini rtl">
    <div class="wrapper">
        <?php if ($userdata['usertype'] == "mainadmin") { ?>
            <?php include('includes/nav.php'); ?>
            <?php include('includes/sidebar.php'); ?>

            <div class="content-wrapper">
                <?php include('includes/pagetitle.php'); ?>
                <style>
                    canvas {
                        max-width: 500px;
                        max-height: 300px; /* Fixed height */
                        margin: 0 auto;
                        background-color: white;
                        border-radius: 8px;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                        margin: 5px;
                        padding: 2px;
                    }
                    #loader {
                        position: fixed;
                        left: 0;
                        top: 0;
                        width: 100%;
                        height: 100%;
                        background: rgba(0, 0, 0, 0.5);
                        color: #fff;
                        text-align: center;
                        line-height: 100vh;
                        font-size: 24px;
                        z-index: 9999; /* Ensures it is on top of other content */
                    }
                </style>

                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                <script src="https://cdn.jsdelivr.net/npm/chart.js@4.0.1"></script>

                <main class="app-content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card card-primary">
                                    <div class="card-header">
                                        <h3 class="card-title"><i class="fa fa-line-chart"></i> &nbsp;Custom Analytics</h3>
                                    </div>

                                    <div class="card-body">
                                        <div id="loader" style="display: none;">
                                            <p>Loading...</p>
                                        </div>
                                        <form class="row mb-3" id="dateForm">
                                            <div class="col-md-3 mb-2">
                                                <input type="date" placeholder="From Date" id="typea" name="fromdate" value="<?php echo date('Y-m-d',strtotime('-28 days')); ?>" class="form-control" />
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <input type="date" placeholder="To Date" id="typeb" name="todate" value="<?php echo $date; ?>" class="form-control" />
                                            </div>
                                            <div class="col-md-3 mb-2">
                                                <button type="button" id="searchBtn" class='btn btn-primary'>Search</button>
                                            </div>
                                        </form>

                                        <div class="row">
                                            <canvas id="myChart"></canvas><br>
                                            <canvas id="myChart2"></canvas><br>
                                            <canvas id="myChart3"></canvas><br>
                                            <canvas id="myChart4"></canvas><br>
                                            <canvas id="myChart5"></canvas><br>
                                            <canvas id="myChart6"></canvas><br>
                                            <canvas id="myChart7"></canvas><br>
                                            <canvas id="myChart8"></canvas><br>
                                            <canvas id="myChart9"></canvas><br>
                                            <canvas id="myChart10"></canvas>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
             <script>
// Function to copy text to the clipboard
function copyToClipboard(text) {
    const tempInput = document.createElement('input');
    tempInput.value = text;
    document.body.appendChild(tempInput);
    tempInput.select();
    document.execCommand('copy');
    document.body.removeChild(tempInput);
    alert('Data copied to clipboard!');
}

// Function to attach double-click event to a chart
function attachDoubleClickEvent(chartId, data) {
    const chartElement = document.getElementById(chartId);
    chartElement.addEventListener('dblclick', () => {
        const dataString = JSON.stringify(data, null, 2); // Format the data as JSON string
        copyToClipboard(dataString);
    });
}

// Generate random colors for each bar
function generateRandomColors(count) {
    const colors = [];
    for (let i = 0; i < count; i++) {
        // Generate random RGB color
        const color = `rgba(${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, 0.7)`;
        colors.push(color);
    }
    return colors;
}

// Update function to include double-click event and handle multiple colors
function updateChart(chartId, type, labels, data, colors, title) {
    const chartElement = document.getElementById(chartId);

    // Destroy the existing chart if it exists
    if (Chart.getChart(chartElement)) {
        Chart.getChart(chartElement).destroy();
    }

    // Generate dynamic colors if no colors provided or generate for multiple bars
    if (colors.length < data.length) {
        colors = generateRandomColors(data.length);
    }

    // Create a new chart
    const chart = new Chart(chartElement, {
        type: type,
        data: {
            labels: labels,
            datasets: [{
                label: title, // Ensure there is a label for the dataset
                backgroundColor: colors, // Apply the dynamic colors
                data: data,
                borderColor: colors.map(color => color.replace('0.7', '1')), // Optionally add border color
                borderWidth: 1 // Optional: Adjust border width
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { 
                    display: true,
                    position: 'top' // Optional: Adjust legend position
                },
                title: {
                    display: true,
                    text: title || "Default Chart Title"
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                },
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Attach double-click event for copying data
    attachDoubleClickEvent(chartId, {
        labels: labels,
        data: data
    });
}


// Function to fetch and update chart data
function fetchData(fromDate, toDate) {
    // Show the loader
    document.getElementById('loader').style.display = 'block';

    return fetch(`portalsummaryapi.php?fromdate=${fromDate}&todate=${toDate}&_=${Date.now()}`)
        .then(response => response.json())
        .then(result => {
            // Hide the loader
            document.getElementById('loader').style.display = 'none';

            // Use the result data
            return result;
        })
        .catch(error => {
            // Hide the loader on error
            document.getElementById('loader').style.display = 'none';
            console.error('Error fetching data:', error);
        });
}

// Function to update charts based on new data
async function updateCharts(fromDate, toDate) {
    try {
        const result = await fetchData(fromDate, toDate);
        const data = result;  // Assign the fetched result to data variable

        // Check if data is available
        if (!data) {
            alert("No data found for the selected date range. Please select a different date range and try again.");
            return;
        }

        // Calculate total profits
        const totalNSDLProfit = data.nsdl_total_newpan_profit + data.nsdl_total_csfpan_profit;
        const totalEKYCProfit = data.ekyc_total_csfpan_profit + data.ekyc_total_newpan_profit;

        // Update existing charts
        updateChart('myChart', 'bar', 
            ['Success New PAN', 'Rejected New PAN', 'New NSDL Profit', 'Total NSDL Profit'], 
            [data.nsdl_total_success_newpan, data.nsdl_total_rejected_newpan, data.nsdl_total_newpan_profit, totalNSDLProfit], 
            ['#FF5733', '#33FF57', '#3357FF'], 
            'NSDL New PAN Statistics'
        );

        updateChart('myChart2', 'bar', 
            ['Success CSF PAN', 'Rejected CSF PAN', 'CSF NSDL Profit','Total NSDL Profit'], 
            [data.nsdl_total_success_csfpan, data.nsdl_total_rejected_csfpan, data.nsdl_total_csfpan_profit, totalNSDLProfit], 
            ['#3357FF', '#FF33B2', '#B233FF'], 
            'NSDL CSF PAN Statistics'
        );

        updateChart('myChart3', 'bar', 
            ['eKYC CSF Success', 'eKYC CSF Refund', 'CSF eKYC Profit', 'Total eKYC Profit'], 
            [data.ekyc_total_csf_success, data.ekyc_total_csf_refund, data.ekyc_total_csfpan_profit, totalEKYCProfit], 
            ['#B233FF', '#FF8C00', '#FF69B4'], 
            'eKYC CSF Statistics'
        );

        updateChart('myChart4', 'bar', 
            ['eKYC New Success', 'eKYC New Refund', 'New eKYC Profit', 'Total eKYC Profit'], 
            [data.ekyc_total_new_success, data.ekyc_total_new_refund, data.ekyc_total_newpan_profit, totalEKYCProfit], 
            ['#FF69B4', '#8A2BE2'], 
            'eKYC New Statistics'
        );

        updateChart('myChart5', 'pie', 
            ['Total Loaded Amount'], 
            [data.total_amount], 
            ['#5F9EA0'], 
            'Last Payment Loaded in Wallet'
        );

        updateChart('myChart6', 'pie', 
            ['Total Login Users', 'Total Login Users Profit'], 
            [data.total_loginusers, data.total_loginusers_profit], 
            ['#D2691E', '#CD5C5C'], 
            'Total Login Users Distribution'
        );
        
                // Extract data for chart
const utrNumbers = data.duplicate.duplicate_qr_collection_data.map(item => item.UTR_Number);
const utrUsers = data.duplicate.duplicate_qr_collection_data.map(item => item.username); // Adjusted to fetch user info
const utrCounts = data.duplicate.duplicate_qr_collection_data.map(item => item.duplicate_count); // Actual counts from data

// Prepare the chart labels and datasets
const chartLabels1 = utrNumbers.map((ref, index) => `${ref} (${utrUsers[index]})`); // Combine reference and user info

        updateChart('myChart7', 'pie', 
            chartLabels1, 
            utrCounts, 
            ['#B233FF', '#FF33B2', '#3357FF', '#33FF57', '#FF5733'], 
            'Duplicate UTR Numbers'
        );

        // Extract data for chart
const paymentRefs = data.duplicate.duplicate_paymentreq.map(item => item.reference);
const paymentUsers = data.duplicate.duplicate_paymentreq.map(item => item.user); // Adjusted to fetch user info
const paymentCounts = data.duplicate.duplicate_paymentreq.map(item => item.duplicate_count); // Actual counts from data

// Prepare the chart labels and datasets
const chartLabels = paymentRefs.map((ref, index) => `${ref} (${paymentUsers[index]})`); // Combine reference and user info

// Update the chart
updateChart(
    'myChart8',
    'bar',
    chartLabels, // Use combined labels
    paymentCounts, // Count of duplicates
    ['#FF5733', '#33FF57', '#3357FF', '#FF33B2', '#B233FF'], // Colors
    'Duplicate Payment References'
);


// Update myChart9 for eKYC Total 20 Repeaters with multicolor bars
const ekycLabels = data.ekyc_total_20_repeaters.map(item => item.username); // Extract usernames
const ekycData = data.ekyc_total_20_repeaters.map(item => item.pan_count);  // Extract pan counts

if (ekycLabels.length > 0) {
    updateChart('myChart9', 'bar', 
        ekycLabels,   // Usernames as labels on X-axis
        ekycData,     // PAN counts as data on Y-axis
        [],           // Leave colors empty to generate random colors
        'eKYC Total 20 Repeaters: User IDs and PAN Counts'  // Title for chart
    );
}

// Update myChart10 for NSDL Total 20 Repeaters with multicolor bars
const nsdlLabels = data.nsdl_total_20_repeaters.map(item => item.username); // Extract usernames
const nsdlData = data.nsdl_total_20_repeaters.map(item => item.pan_count);  // Extract pan counts

if (nsdlLabels.length > 0) {
    updateChart('myChart10', 'bar', 
        nsdlLabels,   // Usernames as labels on X-axis
        nsdlData,     // PAN counts as data on Y-axis
        [],           // Leave colors empty to generate random colors
        'NSDL Total 20 Repeaters: User IDs and PAN Counts'  // Title for chart
    );
}


    } catch (error) {
        console.error("Error updating charts:", error);
        alert("Error updating charts: " + error.message);
    }
}

// Handle the search button click event
document.getElementById('searchBtn').addEventListener('click', () => {
    const fromDate = document.querySelector('input[name="fromdate"]').value;
    const toDate = document.querySelector('input[name="todate"]').value;

    // Update the charts based on the selected dates
    updateCharts(fromDate, toDate);
});

// Fetch and update charts when the page loads if needed
document.addEventListener('DOMContentLoaded', () => {
    const fromDate = document.querySelector('input[name="fromdate"]').value;
    const toDate = document.querySelector('input[name="todate"]').value;
    if (fromDate && toDate) {
        updateCharts(fromDate, toDate);
    }
});
                </script>

        <?php } else {
            header("Location:../dashboard");
            echo '<script>window.location = "../dashboard"</script>';
        } ?>
        <?php include('includes/footer.php'); ?>
    </div>
</body>
</html>

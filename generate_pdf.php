<?php
require('C:/xampp/htdocs/inventry/vendor/fpdf/fpdf/fpdf.php');
require('C:/xampp/htdocs/inventry/db.php'); // Include your database connection

class PDF extends FPDF
{
    private $data;

    // Constructor to accept data
    function __construct($data)
    {
        parent::__construct();
        $this->data = $data;
    }

    // Page header
    function Header()
    {
        $this->SetTextColor(0, 102, 204); // Blue color
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'GATE PASS', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, '(For the use of equipment to be carried out of CAA which belongs to CAA)', 0, 1, 'C');
        $this->Ln(5);
    }

    // Page footer
    function Footer()
    {
        $this->SetTextColor(128, 128, 128); // Gray color
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    // Draw page border
    function PageBorder()
    {
        $this->SetDrawColor(0, 0, 0); // Black border color
        $this->SetLineWidth(0.5); // Border thickness
        $this->Rect(10, 10, $this->GetPageWidth() - 20, $this->GetPageHeight() - 20); // Draw border
    }

    function FormContent()
    {
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', '', 10);
    
        $this->Cell(30, 10, 'Date:', 0, 0, 'L');
        $this->Cell(50, 10, '', 0, 0, 'L');
        $this->Cell(30, 10, 'Time:', 0, 0, 'L');
        $this->Cell(50, 10, '', 0, 0, 'L');
        $this->Cell(30, 10, 'Vehicle No:', 0, 1, 'L');
        $this->Cell(30, 10, '', 0, 0, 'L');
        $this->Cell(50, 10, '', 0, 0, 'L');
        $this->Cell(30, 10, '', 0, 0, 'L');
        $this->Cell(50, 10, '', 0, 1, 'L');
        $this->Ln(3);
    
        // Table Header
        $this->SetFillColor(0, 102, 204);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(0, 0, 0);
        $this->SetFont('Arial', 'B', 10);
    
        $this->Cell(15, 7, 'Item No', 1, 0, 'C', true);
        $this->Cell(60, 7, 'Description', 1, 0, 'C', true);
        $this->Cell(30, 7, 'Inventory No', 1, 0, 'C', true);
        $this->Cell(40, 7, 'Serial No/Reference', 1, 0, 'C', true);
        $this->Cell(40, 7, 'Remark', 1, 0, 'C', true);
        $this->Ln();
    
        // Table Rows
        $this->SetFillColor(255, 255, 255);
        $this->SetTextColor(0, 0, 0);
        $this->SetFont('Arial', '', 10);
    
        foreach ($this->data as $row) {
            $this->Cell(15, 10, isset($row['inventory_id']) ? $row['inventory_id'] : 'N/A', 1, 0, 'C', true);
            $this->Cell(60, 10, isset($row['description']) ? implode(' ', array_slice(explode(' ', $row['description']), 0, 6)) : 'N/A', 1, 0, 'L', true);

            $this->Cell(30, 10, isset($row['inventoryNo']) ? $row['inventoryNo'] : 'N/A', 1, 0, 'C', true);
            $this->Cell(40, 10, isset($row['serialNo']) ? $row['serialNo'] : 'N/A', 1, 0, 'C', true);
            $this->MultiCell(40, 10, isset($row['sender_name']) ? $row['sender_name'] . "\n" . $row['sender_employee_number'] : 'N/A', 1, 'C', true);



        }
    }

    // Section for signatures
    function Signatures()
    {
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 102, 204); // Blue text

        // First Row
        $this->Cell(90, 10, 'Prepared by (Action Officer)', 0, 0, 'L');
        $this->Cell(90, 10, 'Authorized by (Sectional/Divisional Head)', 0, 1, 'L');

        // Names and Signatures
        $this->SetTextColor(0, 0, 0); // Black text
        $this->Cell(90, 10, 'Name: Ravin Talagala.', 0, 0, 'L');
        $this->Cell(90, 10, 'Name: .................................', 0, 1, 'L');

        $this->Cell(90, 10, 'Signature: .............................................', 0, 0, 'L');
        $this->Cell(90, 10, 'Signature: .............................................', 0, 1, 'L');

        $this->Ln(5);

        // Second Row
        $this->SetTextColor(0, 102, 204); // Blue text
        $this->Cell(90, 10, 'Accepted by (the officer to whom the equipment is issued)', 0, 0, 'L');
        $this->Cell(90, 10, 'Verified by (Security Officer)', 0, 1, 'L');

        // Names and Signatures
        $this->SetTextColor(0, 0, 0); // Black text
        $this->Cell(90, 10, 'Name: .................................', 0, 0, 'L');
        $this->Cell(90, 10, 'Name: .................................', 0, 1, 'L');

        $this->Cell(90, 10, 'Signature: .............................................', 0, 0, 'L');
        $this->Cell(90, 10, 'Signature: .............................................', 0, 1, 'L');

        $this->Ln(3);
    }

    // Section for returning equipment
    function ReturnSection()
    {
        $this->SetFont('Arial', 'I', 6);
        $this->SetTextColor(128, 0, 0); // Dark red text
        $this->Cell(0, 10, 'Use when returning the equipment to CAA (if applicable)', 0, 1, 'L');

        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(0, 0, 0); // Black text
        $this->MultiCell(0, 10, "The officer returning the equipment is required to obtain the signature of the relevant parties.\nAll the above mentioned equipment are brought to CAA, on..................(Date) at ...............(Time)", 0, 'L');

        $this->Ln(3);

        // Signatures for returning equipment
        $this->Cell(90, 10, 'Name: ...............................................', 0, 1, 'L');
        $this->Cell(90, 10, '(To whom the equipment is issued)', 0, 1, 'L');
        $this->Cell(90, 10, 'Signature: ...........................................', 0, 1, 'L');

        $this->Ln(3);

        $this->Cell(90, 10, 'All the above mentioned equipment are brought to CAA premises.', 0, 1, 'L');

        $this->Cell(90, 10, 'Name: ...............................................', 0, 1, 'L');
        $this->Cell(90, 10, '(Security Officer)', 0, 1, 'L');
        $this->Cell(90, 10, 'Signature: ...........................................', 0, 1, 'L');

        $this->Ln(3);

        $this->Cell(90, 10, 'All the above equipment are stored in the Section/Division', 0, 1, 'L');

        $this->Cell(90, 10, 'Name: ...............................................', 0, 1, 'L');
        $this->Cell(90, 10, '(Sectional/Divisional Head)', 0, 1, 'L');
        $this->Cell(90, 10, 'Signature: ...........................................', 0, 1, 'L');
    }
}

// Fetch data from the database
$data = array();
$connection = new mysqli("localhost", "root", "", "aviation_inventory");

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
if (isset($_GET['id'])) {
    $inventry_id = $_GET['id'];

    $sql = "SELECT 
    inventory.iid AS inventory_id,
    inventory.itemType,
    inventory.brand,
    inventory.model,
    inventory.description,
    inventory.serialNo,
    inventory.inventoryNo,
    inventory.warrantyDate,
    inventory.cost,
    inventory.purchaseDate,
    inventory.status,
    inventory.created_at,
    inventory.senderName AS Receiver_Name,
    inventory.senderEmployeeNumber AS Receiver_EmployeeNumber,
    inventory.senderLocation,
    latest_issue.issue_name,
    latest_issue.issue_employee_number,
    latest_issue.sender_name,
    latest_issue.sender_employee_number,
    latest_issue.unit,
    repairing_table.note AS repair_note,
    repairing_table.date AS repair_date
FROM 
    inventory
LEFT JOIN 
    (
        SELECT 
            issue_details.inventory_id, 
            issue_details.issue_name, 
            issue_details.issue_employee_number, 
            issue_details.sender_name,
            issue_details.sender_employee_number, -- Ensure this column is included
            issue_details.unit
        FROM 
            issue_details
        INNER JOIN 
            (
                SELECT 
                    inventory_id, 
                    MAX(id) AS latest_id
                FROM 
                    issue_details
                GROUP BY 
                    inventory_id
            ) AS latest ON issue_details.inventory_id = latest.inventory_id
            AND issue_details.id = latest.latest_id
    ) AS latest_issue ON inventory.iid = latest_issue.inventory_id
LEFT JOIN 
    repairing_table ON inventory.iid = repairing_table.inventory_id
WHERE 
    inventory.iid = ?
ORDER BY 
    inventory.iid DESC
LIMIT 1;


";

    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $inventry_id);
    $stmt->execute();
    $result = $stmt->get_result(); // Fetch the result set

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    } else {
        $data[] = array('message' => 'No records found'); // Add message to the data array
    }

    $stmt->close();
}
$connection->close();

// Create PDF instance and add content
$pdf = new PDF($data);
$pdf->AddPage();
$pdf->PageBorder();
$pdf->FormContent();
$pdf->Ln(1);
$pdf->Signatures();
$pdf->Ln(1);
$pdf->ReturnSection();
$pdf->Output();
?>

<?php
defined('BASEPATH') or exit('no direct script access allowed');

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Location_config extends MX_Controller
{
	
	public function __construct()
	{

		parent::__construct();
		if (!$this->session->userdata('logged_in')) {
			redirect('login', 'index');
		}
		$this->load->library('form_validation');

		$this->data = array();
		
		$this->data['user_profile'] = $this->session->userdata('logged_in');

		//--Start Get User Group Privillege
		$this->load->model('menu/M_menu');
		$this->load->model('user_group/M_user_group');

		//Group Menu Privillege
		$menuPrivillege = $this->M_menu->getMenuByGroup($this->session->userdata('logged_in')['USER_GROUP_ID']);
		$this->data['menu_privillege'] = $menuPrivillege;

		//Get Group Action Privillege
		$menu_id = $this->M_menu->getSubMenuId($menuPrivillege, $this->uri->segment(1));
		$this->data['access_privillege'] = $this->M_menu->getAccessPrivellege($this->session->userdata('logged_in')['USER_GROUP_ID'], $menu_id);
		$this->data['element_privillege'] = $this->M_menu->getAccessElementPrivellege($this->session->userdata('logged_in')['USER_GROUP_ID'], $menu_id);
		//--End User Group Privillege

		$this->data['msg'] = "";

		$this->load->model('M_location_config');
		$this->load->model('user/M_user');
		$this->load->model('client/M_client');

	}

	public function index()
	{
		if (empty($this->data['access_privillege'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$this->data["location_list"] = $this->M_location_config->getListLocation(0);
			
			$this->load->view('v_list', $this->data);
		}
	}

	public function detail_location($location_id=0)
	{
		$this->data["location_detail"] = $this->M_client->getLocationById($location_id);
		$this->data["location_id"] = $location_id;
		// Master Config
		$this->data["Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'], getenv('HOST_API') . "/v1/account/config"), true);
		$this->data["allowance"] = isset($this->data["Payroll_list"]["payroll"]["allowance"]) ? $this->data["Payroll_list"]["payroll"]["allowance"] : [];
		$this->data["deduction"] = isset($this->data["Payroll_list"]["payroll"]["deduction"]) ? $this->data["Payroll_list"]["payroll"]["deduction"] : [];

		// Location Config
		$this->data["Location_Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'], getenv('HOST_API') . "/v1/location/config/" . $location_id), true);
		$this->data["location_allowance"] = isset($this->data["Location_Payroll_list"]["payroll"]["allowance"]) ? $this->data["Location_Payroll_list"]["payroll"]["allowance"] : [];
		$this->data["location_deduction"] = isset($this->data["Location_Payroll_list"]["payroll"]["deduction"]) ? $this->data["Location_Payroll_list"]["payroll"]["deduction"] : [];

		$this->load->view('v_detail_location', $this->data);
	}

	public function add()
	{
		$this->load->library('form_validation');
		$this->data["user_group_list"] = $this->M_user_group->getList();
		$this->load->view('v_form', $this->data);
	}

	public function edit($user_id = 0)
	{
		$this->load->library('form_validation');
		$this->data["data"] = $this->M_user->getById($user_id);
		$this->data["user_group_list"] = $this->M_user_group->getList();
		$this->load->view('v_form', $this->data);
	}

	public function save()
	{
		$data["payroll"]["allowance"] = json_decode($this->input->post('checked_allowance'), true);
		$data["payroll"]["deduction"] = json_decode($this->input->post('checked_deduction'), true);
		$location_id = $this->input->post('location_id');
		$data = json_encode($data,1);

		// Hit update config
		$url=getenv('HOST_API')."/v1/location/config/".$location_id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$data),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Config Lokasi Berhasil Diubah!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('location_config/detail_location/'.$location_id);
	}

	public function del($id)
	{
		$url=getenv('HOST_API')."/v1/Payroll/".$id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"DELETE"),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Pengumuman berhasil dihapus');
		} else {
			$this->session->set_flashdata('failed', 'Maaf, Ada kesalahan. Data tidak berhasil dihapus.');
		}
		redirect('Payroll');
	}

	public function publish($id, $tipe)
	{
		$dataInsert['status'] = $tipe;
		$body_str=json_encode($dataInsert,true);
		$url=getenv('HOST_API')."/v1/Payroll/".$id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$body_str),true);
		if($result['status']==true){
			if ($tipe == 'active') {
				$this->session->set_flashdata('success', 'Selamat, Pengumuman sukses diaktifkan');
			} else {
				$this->session->set_flashdata('failed', 'Selamat, Pengumuman sukses di non-aktifkan');
			}
		} else {
			$this->session->set_flashdata('failed', 'Maaf, Ada kesalahan. Data tidak berhasil diubah.');
		}
		redirect('Payroll');
	}

	function view_data_query()
	{
		$location = $this->input->post('location');
		$monthYear = $this->input->post('monthYear');
		$query  = "SELECT *
					from vw_employee_placement_location_resign";
		$search = array('fullname', 'email');
		$where = null;
		$isWhere = "location_id=".$location." AND resign_date is null";
		$isGroupBy = null;
		$employeeList = json_decode($this->M_user->get_tables_query($query, $search, $where, $isWhere, $isGroupBy));
		$detailData = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'], getenv('HOST_API') . "/v1/employee/payslip?location_id=" . $location . "&date_period=" . $monthYear), true);

		foreach ($employeeList->data as $key => $employee) {
			foreach ($detailData as $keyDetail => $detail) {
				if ($employee->employee_id == $detail["employee_id"]) {
					$employeeList->data[$key]->detail = $detail;
				}
			}
		}
		
		header('Content-Type: application/json');
		echo json_encode($employeeList);
	}

	function get_allowance_deduction()
	{
		$location_id = $this->input->post('location');

		// Location Config
		$this->data["Location_Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'], getenv('HOST_API') . "/v1/location/config/" . $location_id), true);
		$this->data["location_allowance"] = isset($this->data["Location_Payroll_list"]["payroll"]["allowance"]) ? $this->data["Location_Payroll_list"]["payroll"]["allowance"] : [];
		$this->data["location_deduction"] = isset($this->data["Location_Payroll_list"]["payroll"]["deduction"]) ? $this->data["Location_Payroll_list"]["payroll"]["deduction"] : [];
		
		// Set header response sebagai JSON
		header('Content-Type: application/json');
		echo json_encode($this->data["Location_Payroll_list"]);
		exit; // Pastikan tidak ada output tambahan
	}

	public function save_payslip()
	{
		// Set header response as JSON
		$this->output->set_content_type('application/json');
		
		try {
			$json_input = $this->input->raw_input_stream;
			$data = json_decode($json_input, true);
			
			if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
				$data = $this->input->post();
			}
			
			$response = json_decode(
				httpSend(
					$this->session->userdata('logged_in')['TOKEN'],
					getenv('HOST_API') . "/v1/employee/payslip",
					"POST",
					json_encode($data)
				),
				true
			);
			
			// Return success response using CodeIgniter's output class
			$this->output->set_output(json_encode([
				'success' => true,
				'message' => 'Payslip saved successfully',
				'data' => $response
			]));
		} catch (Exception $e) {
			$this->output->set_output(json_encode([
				'success' => false,
				'message' => 'Failed to save payslip: ' . $e->getMessage()
			]));
		}
	}

	public function generate_pdf_api() 
	{
		$employee_id = (int) $this->input->post('employee_id');
		$period_input = $this->input->post('period');

		$date = DateTime::createFromFormat('F Y', $period_input);
		$date_period = $date ? $date->format('Y-m') : null;

		$data = [
			'employee_id' => $employee_id,
			'date_period' => $date_period
		];

		$data = json_encode($data);

		// Hit API download payslip
		$url=getenv('HOST_API')."/v1/employee/payslip/pdf/single";
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"POST",$data),true);
		if(!empty($result['url'])){
			// Output the generated PDF
            echo $result['url'];
        }else{
			echo json_encode(['error' => 'PDF generation failed']);
        }
	    exit;
	}

	public function closed_period() 
	{
		$location_id = (int) $this->input->post('location_id');
		$period_input = $this->input->post('period');

		$date = DateTime::createFromFormat('F Y', $period_input);
		$date_period = $date ? $date->format('Y-m') : null;

		$data = [
			'location_id' => $location_id,
			'date_period' => $date_period
		];

		$data = json_encode($data);

		// Hit API close period
		$url=getenv('HOST_API')."/v1/employee/payslip/close";
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"POST",$data),true);
		if($result['message']=="ok"){
            echo json_encode(['success' => true, 'message' => 'Period closed successfully']);
        }else{
			http_response_code(400);
			echo json_encode(['error' => true, 'message' => $result['message']]);
        }
	    exit;
	}

	public function generate_pdf() 
	{
        ini_set('display_errors', 0);
        error_reporting(0);
        
        try {
            // Get the raw POST data (JSON)
            $json_data = $this->input->raw_input_stream;
            $post_data = json_decode($json_data, true);
            
            // If JSON parsing failed, try regular POST
            if (json_last_error() !== JSON_ERROR_NONE) {
                $post_data = $this->input->post();
            }
            
            // Validate required data
            if (empty($post_data)) {
                header('HTTP/1.1 400 Bad Request');
                header('Content-Type: application/json');
                echo json_encode(['error' => 'No data received']);
                exit;
            }
            
            // Extract the data
            $data = [
                'employee_id' => isset($post_data['employee_id']) ? $post_data['employee_id'] : '',
                'employee_name' => isset($post_data['employee_name']) ? $post_data['employee_name'] : '',
                'position' => isset($post_data['position']) ? $post_data['position'] : '',
                'unit' => isset($post_data['unit']) ? $post_data['unit'] : '',
                'period' => isset($post_data['period']) ? $post_data['period'] : '',
                'allowances' => isset($post_data['allowances']) ? $post_data['allowances'] : [],
                'deductions' => isset($post_data['deductions']) ? $post_data['deductions'] : [],
                'bank_name' => isset($post_data['bank_name']) ? $post_data['bank_name'] : '',
                'account_name' => isset($post_data['account_name']) ? $post_data['account_name'] : '',
				'base_salary' => isset($post_data['base_salary']) ? $post_data['base_salary'] : 0,
            ];
            
            // Validate essential fields
            if (empty($data['employee_name']) || empty($data['period'])) {
                header('HTTP/1.1 400 Bad Request');
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Employee name and period are required']);
                exit;
            }
            
            // Configure Dompdf
            $options = new \Dompdf\Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true); // To allow loading images
            $options->set('defaultFont', 'Helvetica');
            
            // Initialize Dompdf
            $dompdf = new \Dompdf\Dompdf($options);
            
            // Load the view and pass the data
            $html = $this->load->view('payslip_template', $data, true);
            
            // Load HTML to Dompdf
            $dompdf->loadHtml($html);
            
            // Set paper size and orientation
            $dompdf->setPaper('A4', 'portrait');
            
            // Render the PDF
            $dompdf->render();
            
            // Generate a filename
            $filename = "payslip_" . str_replace(' ', '_', $data['employee_name']) . "_" . str_replace(' ', '_', $data['period']) . ".pdf";
            
            // Clear any output buffers
            while (ob_get_level()) {
                ob_end_clean();
            }
            
            // Set headers for PDF download
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            
            // Output the generated PDF
            echo $dompdf->output();
            exit;
            
        } catch (Exception $e) {
            // Handle any exceptions
            header('HTTP/1.1 500 Internal Server Error');
            header('Content-Type: application/json');
            echo json_encode(['error' => 'PDF generation failed: ' . $e->getMessage()]);
            exit;
        }
    }

	public function generate_excel()
	{
		// Create new Spreadsheet object
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		
		// Get the raw POST data (JSON)
		$json_data = $this->input->raw_input_stream;
		$post_data = json_decode($json_data, true);
		
		// If JSON parsing failed, try regular POST
		if (json_last_error() !== JSON_ERROR_NONE) {
			$post_data = $this->input->post();
		}
		// Validate required data
		if (empty($post_data)) {
			header('HTTP/1.1 400 Bad Request');
			header('Content-Type: application/json');
			echo json_encode(['error' => 'No data received']);
			exit;
		}
		
		// Extract the data
		$data = [
			'period' => isset($post_data['period']) ? $post_data['period'] : '2025-06',
			'allowances' => isset($post_data['allowances']) ? $post_data['allowances'] : [],
			'deductions' => isset($post_data['deductions']) ? $post_data['deductions'] : [],
		];
		
		// Set column headers
		$this->addMergedHeader($sheet, 'A2:A3', 'No');
		$this->addMergedHeader($sheet, 'B2:B3', 'Employee ID');
		$this->addMergedHeader($sheet, 'C2:C3', 'Full Name');
		$this->addMergedHeader($sheet, 'D2:D3', 'Job Position');
		$this->addMergedHeader($sheet, 'E2:E3', 'Basic Salary');

		$sheet->setCellValue('A1', 'Period:');
		$sheet->setCellValue('B1', $data['period']);

		// Looping array Allowances
		$col = 'F';
		$allowance_start_col = $col;
		foreach ($data['allowances'] as $allowance) {
			$sheet->setCellValue($col . '3', ucfirst($allowance));
			$col++;
		}
		$allowance_end_col = chr(ord($col) - 1); // Get previous column letter

		// Merge the first row of allowance (if there are allowances)
		if (count($data['allowances']) > 0) {
			$this->addMergedHeader($sheet, $allowance_start_col . '2:' . $allowance_end_col . '2', 'Allowances');
		}

		// Looping array Deductions
		$deduction_start_col = $col;
		foreach ($data['deductions'] as $deduction) {
			$sheet->setCellValue($col . '3', ucfirst($deduction));
			$col++;
		}
		$deduction_end_col = chr(ord($col) - 1); // Get previous column letter

		// Merge the first row of deduction (if there are deductions)
		if (count($data['deductions']) > 0) {
			$this->addMergedHeader($sheet, $deduction_start_col . '2:' . $deduction_end_col . '2', 'Deductions');
		}
	
		// Auto size columns
		$sheet->getColumnDimension('A')->setAutoSize(true);
		$sheet->getColumnDimension('B')->setAutoSize(true);
		$sheet->getColumnDimension('C')->setAutoSize(true);
		$sheet->getColumnDimension('D')->setAutoSize(true);
		$sheet->getColumnDimension('E')->setAutoSize(true);
		$sheet->getColumnDimension($allowance_start_col)->setAutoSize(true);
		$sheet->getColumnDimension($deduction_start_col)->setAutoSize(true);
		
		// Set filename
		$filename = 'template_' . date('YmdHis') . '.xlsx';
		ob_clean();
		// Redirect output to client browser
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '"');
		header('Cache-Control: max-age=0');
		
		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

	private function addMergedHeader($sheet, $range, $text, $fontSize = 12, $isBold = true)
	{
		$sheet->mergeCells($range);
		$sheet->setCellValue(explode(':', $range)[0], $text);
		
		$style = $sheet->getStyle($range);
		$style->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
		$style->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		
		if ($isBold) {
			$style->getFont()->setBold(true);
		}
		
		$style->getFont()->setSize($fontSize);
	}

	public function upload_and_process_excel()
    {
        if (empty($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
            $this->output
                 ->set_status_header(400)
                 ->set_content_type('application/json')
                 ->set_output(json_encode(['error' => 'No file uploaded or an error occurred during upload.']));
            return;
        }

        $fileTmpPath = $_FILES['excel_file']['tmp_name'];
        $fileName = $_FILES['excel_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExtension !== 'xlsx') {
            $this->output
                 ->set_status_header(400)
                 ->set_content_type('application/json')
                 ->set_output(json_encode(['error' => 'Invalid file type. Please upload an .xlsx file.']));
            return;
        }

        try {
            $spreadsheet = IOFactory::load($fileTmpPath);
            $sheet = $spreadsheet->getActiveSheet();
        } catch (\Exception $e) {
            $this->output
                 ->set_status_header(500)
                 ->set_content_type('application/json')
                 ->set_output(json_encode(['error' => 'Failed to read the Excel file.']));
            return;
        }
        $datePeriod = $sheet->getCell('B1')->getValue();

        $columnMap = [];
        $currentMainHeader = '';
        $highestColumn = $sheet->getHighestColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col);
            
            $mainHeaderValue = $sheet->getCell($columnLetter . '2')->getValue();

            if ($mainHeaderValue) {
                $currentMainHeader = strtolower($mainHeaderValue);
            }

            $subHeaderValue = $sheet->getCell($columnLetter . '3')->getValue();
            
            $headerName = '';
            $headerType = '';

            if ($subHeaderValue) {
                $headerName = $subHeaderValue;
                if ($currentMainHeader === 'allowances') {
                    $headerType = 'allowance';
                } elseif ($currentMainHeader === 'deductions') {
                    $headerType = 'deduction';
                }
            } elseif ($mainHeaderValue && !$subHeaderValue) {
                $headerName = $mainHeaderValue;
                $headerType = 'static';
            }

            if ($headerName && $headerType) {
                 $columnMap[$columnLetter] = [
                    'key'  => strtolower(str_replace(' ', '_', $headerName)),
                    'type' => $headerType
                ];
            }
        }
        
        $extractedData = [];
        $firstDataRow = 4;
        $highestRow = $sheet->getHighestDataRow();

        for ($row = $firstDataRow; $row <= $highestRow; $row++) {
            $rowData = [];
            $allowances = [];
            $deductions = [];
			$finalData = [];

            $rowData['date_period'] = $datePeriod;

            foreach ($columnMap as $columnLetter => $mapInfo) {
                $cellValue = $sheet->getCell($columnLetter . $row)->getValue();
                $key = $mapInfo['key'];
                $type = $mapInfo['type'];

                if ($type === 'static') {
                    $rowData[$key] = $cellValue;
                } elseif ($type === 'allowance') {
                    $allowances[$key] = $cellValue;
                } elseif ($type === 'deduction') {
                    $deductions[$key] = $cellValue;
                }
            }

			$employee_detail = $this->M_user->get_by_nik($rowData['employee_id']);
			if (!$employee_detail) {
                continue;
            }
			// parse to int of $employee_detail->employee_id
			$finalData['employee_id'] = (int) $employee_detail->employee_id;
            $finalData['date_period'] = $datePeriod;
			$finalData['allowance'] = $allowances;
			$finalData['deduction'] = $deductions;
			$finalData['base_salary'] = $rowData['basic_salary'];

            $extractedData[] = $finalData;
        }

		// Loop each extracted data and save to database
		foreach ($extractedData as $data) {
			$response = json_decode(
				httpSend(
					$this->session->userdata('logged_in')['TOKEN'],
					getenv('HOST_API') . "/v1/employee/payslip",
					"POST",
					json_encode($data)
				),
				true
			);
		}
			
		// Return success response using CodeIgniter's output class
		$this->output->set_output(json_encode([
			'success' => true,
			'message' => 'Payslip saved successfully',
			'data' => $extractedData
		]));
    }
}

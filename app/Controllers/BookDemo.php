<?php

namespace App\Controllers;

use App\Models\BookDemoModel;
use App\Models\Main;
use App\Models\SystemUser;
use Config\Services;

class BookDemo extends BaseController
{
    var $data = array();
    protected $MainModel;

    public function __construct()
    {
        $this->MainModel = new Main();
        $this->data = $this->MainModel->DefaultVariable();
    }

    protected function denyJson($message = 'Access denied')
    {
        echo json_encode([
            'status' => 'fail',
            'message' => $message,
        ]);
    }

    protected function publicUrl($token)
    {
        return rtrim($this->data['path'], '/') . '/gitex-demo/' . rawurlencode($token);
    }

    public function public_form($token = '')
    {
        $model = new BookDemoModel();
        $link = $model->get_link_by_token($token);
        if (empty($link['UID'])) {
            return redirect()->to('https://www.dright.net');
        }

        // Use index.php in the submit URL: on live nginx, pretty-URL POSTs to
        // /gitex-demo/{token}/submit 404, while /index.php/gitex-demo/.../submit works.
        $data = [
            'path' => $this->data['path'],
            'template' => $this->data['template'],
            'token' => $link['Token'],
            'title' => $link['Title'] ?? 'GITEX Global 2026',
            'submit_url' => rtrim($this->data['path'], '/') . '/index.php/gitex-demo/' . rawurlencode($link['Token']) . '/submit',
            'asset_base' => $this->data['template'] . 'book-demo/',
        ];

        return view('book_demo/public_form', $data);
    }

    public function public_submit($token = '')
    {
        $model = new BookDemoModel();
        $link = $model->get_link_by_token($token);
        if (empty($link['UID'])) {
            return redirect()->to('https://www.dright.net');
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }
        if (!is_array($payload)) {
            $payload = [];
        }

        // Honeypot (legacy company_url + current b_hp_x)
        if (!empty($payload['company_url']) || !empty($payload['b_hp_x'])) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'OK']);
        }

        $name = trim((string) ($payload['name'] ?? ''));
        $phone = trim((string) ($payload['phone'] ?? ''));
        $email = trim((string) ($payload['email'] ?? ''));
        $website = trim((string) ($payload['website'] ?? ''));
        $country = trim((string) ($payload['country'] ?? ''));
        $reason = trim((string) ($payload['reason'] ?? ''));
        $event = trim((string) ($payload['event'] ?? 'GITEX Global 2026'));
        $demos = $payload['demo'] ?? [];
        if (!is_array($demos)) {
            $demos = array_filter(array_map('trim', explode(',', (string) $demos)));
        }
        $demos = array_values(array_unique(array_filter(array_map('strval', $demos))));

        $allowedDemos = ['MGW', 'Extended', 'LARIS', 'IntelliSist Technology'];
        $demos = array_values(array_intersect($demos, $allowedDemos));

        $allowedReasons = [
            'Use in own clinic, hospital or lab',
            'Franchise in my country',
            'Investment / partnership',
        ];

        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Please enter your full name.';
        }
        // Contact: digits and optional leading + / spaces only — no letters or dots
        if ($phone === '') {
            $errors['phone'] = 'Please enter your contact number.';
        } elseif (!preg_match('/^\+?[0-9 ]+$/', $phone) || preg_match('/[A-Za-z.]/', $phone)) {
            $errors['phone'] = 'Contact number can only contain digits and optional +. No letters or dots.';
        } else {
            $digits = preg_replace('/\D+/', '', $phone);
            if (strlen($digits) < 7 || strlen($digits) > 15) {
                $errors['phone'] = 'Please enter a valid phone number with country code.';
            }
        }
        if ($email === '') {
            $errors['email'] = 'Please enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[A-Za-z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)+$/', $email)) {
            $errors['email'] = 'Please enter a valid email address, for example name@example.com.';
        }
        if ($website !== '' && !preg_match('/^(https?:\/\/)?[^\s\/]+\.[^\s\/]{2,}.*$/i', $website)) {
            $errors['website'] = 'Please enter a valid website, or leave it empty.';
        }
        if (mb_strlen($country) < 2) {
            $errors['country'] = 'Please enter your country.';
        } elseif (preg_match('/[0-9]/', $country)) {
            $errors['country'] = 'Country name cannot contain numbers.';
        } elseif (!preg_match('/^[\p{L}][\p{L}\s.\'’\-]*$/u', $country)) {
            $errors['country'] = 'Please enter a valid country name.';
        }
        if (count($demos) < 1) {
            $errors['demo'] = 'Please choose at least one product.';
        }
        if (!in_array($reason, $allowedReasons, true)) {
            $errors['reason'] = 'Please choose a reason for the demo.';
        }

        // One submission per email / contact number (active records only)
        if (empty($errors)) {
            $dup = $model->find_duplicate($email, $phone);
            if (!empty($dup['email'])) {
                $errors['email'] = 'This email has already submitted a demo request.';
            }
            if (!empty($dup['phone'])) {
                $errors['phone'] = 'This contact number has already submitted a demo request.';
            }
        }

        if (!empty($errors)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'fail',
                'message' => 'Validation failed',
                'errors' => $errors,
            ]);
        }

        $ua = (string) $this->request->getUserAgent();
        if (strlen($ua) > 500) {
            $ua = substr($ua, 0, 500);
        }

        $id = $model->save_request([
            'FullName' => mb_substr($name, 0, 200),
            'Phone' => mb_substr($phone, 0, 50),
            'Email' => mb_substr($email, 0, 200),
            'Website' => $website !== '' ? mb_substr($website, 0, 255) : null,
            'Country' => mb_substr($country, 0, 100),
            'DemoProducts' => implode(', ', $demos),
            'Reason' => $reason,
            'EventName' => mb_substr($event !== '' ? $event : 'GITEX Global 2026', 0, 100),
            'LinkToken' => $link['Token'],
            'IpAddress' => $this->request->getIPAddress(),
            'UserAgent' => $ua,
            'Archive' => 0,
        ]);

        if (!$id) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'fail',
                'message' => 'Could not save your request. Please try again.',
            ]);
        }

        $submission = [
            'id' => (int) $id,
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'website' => $website,
            'country' => $country,
            'products' => implode(', ', $demos),
            'reason' => $reason,
            'event' => $event !== '' ? $event : 'GITEX Global 2026',
            'submitted' => date('d M Y, h:i A'),
        ];

        // Email runs only after the success JSON is returned to the browser.
        // Failures / SMTP timeouts must never change the form result.
        register_shutdown_function(function () use ($submission) {
            ignore_user_abort(true);
            try {
                if (function_exists('fastcgi_finish_request')) {
                    @fastcgi_finish_request();
                } elseif (function_exists('litespeed_finish_request')) {
                    @litespeed_finish_request();
                }
                $this->send_demo_notification($submission);
            } catch (\Throwable $e) {
                log_message('error', 'Book demo email failed: ' . $e->getMessage());
            }
        });

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'We have received your request and will contact you to confirm your demo.',
            'id' => (int) $id,
        ]);
    }

    public function index()
    {
        $data = $this->data;
        $system = new SystemUser();
        if (!$system->checkAccessKey('book_demo_list')) {
            echo view('header', $data);
            echo '<div class="card"><div class="card-body"><h4>Access denied</h4></div></div>';
            echo view('footer', $data);
            return;
        }

        $model = new BookDemoModel();
        $data['stats'] = $model->get_stats();
        $data['can_view'] = $system->checkAccessKey('book_demo_view');
        $data['can_link'] = $system->checkAccessKey('book_demo_link');
        $data['can_delete'] = $system->checkAccessKey('book_demo_delete');

        echo view('header', $data);
        echo view('book_demo/admin/list', $data);
        echo view('footer', $data);
    }

    public function link()
    {
        $data = $this->data;
        $system = new SystemUser();
        if (!$system->checkAccessKey('book_demo_link')) {
            echo view('header', $data);
            echo '<div class="card"><div class="card-body"><h4>Access denied</h4></div></div>';
            echo view('footer', $data);
            return;
        }

        $model = new BookDemoModel();
        $link = $model->ensure_active_link();
        $data['link'] = $link;
        $data['public_url'] = !empty($link['Token']) ? $this->publicUrl($link['Token']) : '';
        $data['can_list'] = $system->checkAccessKey('book_demo_list');

        echo view('header', $data);
        echo view('book_demo/admin/link', $data);
        echo view('footer', $data);
    }

    public function rotate_link()
    {
        // Permanent one-time link — regeneration disabled
        $this->denyJson('This demo link is permanent and cannot be regenerated.');
    }

    public function datatable()
    {
        $system = new SystemUser();
        if (!$system->checkAccessKey('book_demo_list')) {
            $this->denyJson();
            return;
        }

        $model = new BookDemoModel();
        $filters = [
            'keyword' => $this->request->getPost('keyword'),
            'country' => $this->request->getPost('country'),
            'from' => $this->request->getPost('from'),
            'to' => $this->request->getPost('to'),
        ];

        $records = $model->get_datatables($filters);
        $total = $model->count_datatables($filters);
        $canView = $system->checkAccessKey('book_demo_view');
        $canDelete = $system->checkAccessKey('book_demo_delete');
        $cnt = (int) ($this->request->getPost('start') ?? 0);
        $rows = [];

        foreach ($records as $record) {
            $cnt++;
            $uid = (int) $record['UID'];
            $name = (string) ($record['FullName'] ?? '');
            $email = (string) ($record['Email'] ?? '');
            $phone = (string) ($record['Phone'] ?? '');
            $country = (string) ($record['Country'] ?? '');
            $reason = (string) ($record['Reason'] ?? '');
            $productsRaw = (string) ($record['DemoProducts'] ?? '');
            $ts = !empty($record['SystemDate']) ? strtotime($record['SystemDate']) : false;

            $initials = '';
            $parts = preg_split('/\s+/', trim($name)) ?: [];
            foreach (array_slice($parts, 0, 2) as $part) {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
            if ($initials === '') {
                $initials = '?';
            }

            $personHtml = '<div class="bd-person">'
                . '<span class="bd-avatar" aria-hidden="true">' . htmlspecialchars($initials) . '</span>'
                . '<div><div class="bd-person-name">' . htmlspecialchars($name) . '</div>'
                . '<div class="bd-person-meta">#' . $uid . '</div></div></div>';

            $contactHtml = '<div class="bd-contact">'
                . '<div><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></div>'
                . '<div class="bd-contact-sub">' . htmlspecialchars($phone) . '</div></div>';

            $countryHtml = '<span class="bd-chip">' . htmlspecialchars($country !== '' ? $country : '-') . '</span>';

            $productBits = array_filter(array_map('trim', explode(',', $productsRaw)));
            $productHtml = '<div class="bd-products">';
            if (empty($productBits)) {
                $productHtml .= '<span class="bd-product">-</span>';
            } else {
                foreach ($productBits as $product) {
                    $isAi = stripos($product, 'IntelliSist') !== false;
                    $productHtml .= '<span class="bd-product' . ($isAi ? ' is-ai' : '') . '">'
                        . htmlspecialchars($product) . '</span>';
                }
            }
            $productHtml .= '</div>';

            $reasonHtml = '<span class="bd-reason">' . htmlspecialchars($reason !== '' ? $reason : '-') . '</span>';

            if ($ts) {
                $datetimeHtml = '<div class="bd-datetime"><div class="d">' . htmlspecialchars(date('d M Y', $ts))
                    . '</div><div class="t">' . htmlspecialchars(date('h:i A', $ts)) . '</div></div>';
            } else {
                $datetimeHtml = '<div class="bd-datetime"><div class="d">-</div></div>';
            }

            $actionHtml = '<div class="bd-actions">';
            if ($canView) {
                $actionHtml .= '<a class="bd-icon-btn view" href="' . htmlspecialchars($this->data['path'] . 'book-demo/view/' . $uid)
                    . '" title="View details" aria-label="View details">'
                    . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">'
                    . '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>'
                    . '<span>View</span></a>';
            }
            if ($canDelete) {
                $actionHtml .= '<button type="button" class="bd-icon-btn danger" onclick="DeleteBookDemo(' . $uid
                    . ')" title="Delete" aria-label="Delete request">'
                    . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">'
                    . '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>'
                    . '<path d="M10 11v6M14 11v6M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>'
                    . '<span>Delete</span></button>';
            }
            $actionHtml .= '</div>';

            $rows[] = [
                '<span style="font-weight:700;color:#6b8a7c">' . $cnt . '</span>',
                $personHtml,
                $contactHtml,
                $countryHtml,
                $productHtml,
                $reasonHtml,
                $datetimeHtml,
                $actionHtml,
            ];
        }

        echo json_encode([
            'draw' => (int) ($this->request->getPost('draw') ?? 1),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $rows,
        ]);
    }

    public function view($uid = 0)
    {
        $data = $this->data;
        $system = new SystemUser();
        if (!$system->checkAccessKey('book_demo_view') && !$system->checkAccessKey('book_demo_list')) {
            echo view('header', $data);
            echo '<div class="card"><div class="card-body"><h4>Access denied</h4></div></div>';
            echo view('footer', $data);
            return;
        }

        $model = new BookDemoModel();
        $record = $model->get_by_uid((int) $uid);
        if (empty($record['UID'])) {
            echo view('header', $data);
            echo '<div class="card"><div class="card-body"><h4>Record not found</h4><a href="' . $data['path'] . 'book-demo">Back to list</a></div></div>';
            echo view('footer', $data);
            return;
        }

        $data['record'] = $record;
        echo view('header', $data);
        echo view('book_demo/admin/detail', $data);
        echo view('footer', $data);
    }

    public function delete()
    {
        $system = new SystemUser();
        if (!$system->checkAccessKey('book_demo_delete')) {
            $this->denyJson();
            return;
        }

        $uid = (int) $this->request->getPost('UID');
        if ($uid < 1) {
            $this->denyJson('Invalid record');
            return;
        }

        $model = new BookDemoModel();
        $model->soft_delete($uid);
        echo json_encode([
            'status' => 'success',
            'message' => 'Record deleted',
        ]);
    }

    protected function export_filters()
    {
        return [
            'keyword' => $this->request->getGet('keyword'),
            'country' => $this->request->getGet('country'),
            'from' => $this->request->getGet('from'),
            'to' => $this->request->getGet('to'),
        ];
    }

    protected function export_rows_normalized($filters)
    {
        $model = new BookDemoModel();
        $records = $model->get_export_rows($filters);
        $rows = [];
        $n = 0;
        foreach ($records as $record) {
            $n++;
            $ts = !empty($record['SystemDate']) ? strtotime($record['SystemDate']) : false;
            $rows[] = [
                'no' => $n,
                'name' => (string) ($record['FullName'] ?? ''),
                'phone' => (string) ($record['Phone'] ?? ''),
                'email' => (string) ($record['Email'] ?? ''),
                'website' => (string) ($record['Website'] ?? ''),
                'country' => (string) ($record['Country'] ?? ''),
                'products' => (string) ($record['DemoProducts'] ?? ''),
                'reason' => (string) ($record['Reason'] ?? ''),
                'event' => (string) ($record['EventName'] ?? 'GITEX Global 2026'),
                'submitted' => $ts ? date('d M Y, h:i A', $ts) : '-',
                'submitted_iso' => $ts ? date('Y-m-d H:i', $ts) : '',
            ];
        }
        return $rows;
    }

    protected function build_demo_excel_xml(array $rows, string $metaLine = '')
    {
        $generated = date('d M Y, h:i A');
        if ($metaLine === '') {
            $metaLine = 'Generated: ' . $generated . '  ·  Total: ' . count($rows);
        } else {
            $metaLine = 'Generated: ' . $generated . '  ·  ' . $metaLine . '  ·  Total: ' . count($rows);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";
        $xml .= '<DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
  <Title>D-RIGHT Book Demo Requests</Title>
  <Author>D-RIGHT Technologies</Author>
  <Created>' . date('c') . '</Created>
</DocumentProperties>
<Styles>
  <Style ss:ID="Default" ss:Name="Normal">
    <Alignment ss:Vertical="Center"/>
    <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#12382C"/>
  </Style>
  <Style ss:ID="Brand">
    <Alignment ss:Horizontal="Left" ss:Vertical="Center"/>
    <Font ss:FontName="Calibri" ss:Size="18" ss:Bold="1" ss:Color="#FFFFFF"/>
    <Interior ss:Color="#0F3D2E" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="SubBrand">
    <Alignment ss:Horizontal="Left" ss:Vertical="Center"/>
    <Font ss:FontName="Calibri" ss:Size="11" ss:Color="#D8EEE3"/>
    <Interior ss:Color="#0F3D2E" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="Meta">
    <Alignment ss:Horizontal="Left" ss:Vertical="Center"/>
    <Font ss:FontName="Calibri" ss:Size="10" ss:Color="#3D6554"/>
    <Interior ss:Color="#E8F6EE" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="Header">
    <Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/>
    <Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/>
    <Interior ss:Color="#0E7C4A" ss:Pattern="Solid"/>
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0A5F38"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0A5F38"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0A5F38"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0A5F38"/>
    </Borders>
  </Style>
  <Style ss:ID="CellA">
    <Alignment ss:Vertical="Center" ss:WrapText="1"/>
    <Font ss:FontName="Calibri" ss:Size="10" ss:Color="#12382C"/>
    <Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
    </Borders>
  </Style>
  <Style ss:ID="CellB">
    <Alignment ss:Vertical="Center" ss:WrapText="1"/>
    <Font ss:FontName="Calibri" ss:Size="10" ss:Color="#12382C"/>
    <Interior ss:Color="#F5FAF7" ss:Pattern="Solid"/>
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
    </Borders>
  </Style>
  <Style ss:ID="CellCenterA">
    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
    <Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#0F3D2E"/>
    <Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
    </Borders>
  </Style>
  <Style ss:ID="CellCenterB">
    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
    <Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#0F3D2E"/>
    <Interior ss:Color="#F5FAF7" ss:Pattern="Solid"/>
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E5DB"/>
    </Borders>
  </Style>
  <Style ss:ID="Footer">
    <Alignment ss:Horizontal="Left" ss:Vertical="Center"/>
    <Font ss:FontName="Calibri" ss:Size="9" ss:Italic="1" ss:Color="#5F7F70"/>
    <Interior ss:Color="#EEF6F1" ss:Pattern="Solid"/>
  </Style>
</Styles>
<Worksheet ss:Name="Demo Requests">
  <Table>
    <Column ss:Width="36"/>
    <Column ss:Width="140"/>
    <Column ss:Width="110"/>
    <Column ss:Width="180"/>
    <Column ss:Width="120"/>
    <Column ss:Width="90"/>
    <Column ss:Width="160"/>
    <Column ss:Width="160"/>
    <Column ss:Width="130"/>
    <Column ss:Width="130"/>
    <Row ss:Height="28">
      <Cell ss:MergeAcross="9" ss:StyleID="Brand"><Data ss:Type="String">D-RIGHT Technologies — Book Demo Requests</Data></Cell>
    </Row>
    <Row ss:Height="20">
      <Cell ss:MergeAcross="9" ss:StyleID="SubBrand"><Data ss:Type="String">GITEX Global 2026 · Hall 44 · Stand H44-B20 · Ignite Pakistan Pavilion</Data></Cell>
    </Row>
    <Row ss:Height="20">
      <Cell ss:MergeAcross="9" ss:StyleID="Meta"><Data ss:Type="String">' . htmlspecialchars($metaLine, ENT_XML1) . '</Data></Cell>
    </Row>
    <Row ss:Height="8"><Cell ss:MergeAcross="9"><Data ss:Type="String"></Data></Cell></Row>
    <Row ss:Height="24">
      <Cell ss:StyleID="Header"><Data ss:Type="String">#</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Full Name</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Phone</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Email</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Website</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Country</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Demo For</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Reason</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Event</Data></Cell>
      <Cell ss:StyleID="Header"><Data ss:Type="String">Submitted</Data></Cell>
    </Row>';

        foreach ($rows as $i => $r) {
            $odd = ($i % 2) === 0;
            $c = $odd ? 'CellA' : 'CellB';
            $n = $odd ? 'CellCenterA' : 'CellCenterB';
            $xml .= '
    <Row ss:Height="22">
      <Cell ss:StyleID="' . $n . '"><Data ss:Type="Number">' . (int) $r['no'] . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['name'], ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['phone'], ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['email'], ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars(($r['website'] ?? '') !== '' ? $r['website'] : '-', ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['country'], ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['products'], ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['reason'], ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['event'], ENT_XML1) . '</Data></Cell>
      <Cell ss:StyleID="' . $c . '"><Data ss:Type="String">' . htmlspecialchars($r['submitted'], ENT_XML1) . '</Data></Cell>
    </Row>';
        }

        $xml .= '
    <Row ss:Height="8"><Cell ss:MergeAcross="9"><Data ss:Type="String"></Data></Cell></Row>
    <Row ss:Height="20">
      <Cell ss:MergeAcross="9" ss:StyleID="Footer"><Data ss:Type="String">Confidential · D-RIGHT Technologies (Pvt.) Ltd. · Islamabad, Pakistan · www.dright.net</Data></Cell>
    </Row>
  </Table>
  <WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">
    <PageSetup>
      <Layout x:Orientation="Landscape"/>
      <Header x:Margin="0.3"/>
      <Footer x:Margin="0.3"/>
      <PageMargins x:Bottom="0.4" x:Left="0.3" x:Right="0.3" x:Top="0.4"/>
    </PageSetup>
    <Print>
      <ValidPrinterInfo/>
      <PaperSizeIndex>9</PaperSizeIndex>
      <FitWidth>1</FitWidth>
      <FitHeight>0</FitHeight>
    </Print>
    <Selected/>
    <FreezePanes/>
    <FrozenNoSplit/>
    <SplitHorizontal>5</SplitHorizontal>
    <TopRowBottomPane>5</TopRowBottomPane>
    <ActivePane>2</ActivePane>
  </WorksheetOptions>
</Worksheet>
</Workbook>';

        return "\xEF\xBB\xBF" . $xml;
    }

    public function public_excel($file = '')
    {
        $file = basename((string) $file);
        if (!preg_match('/^book-demo-requests-\d{4}-\d{2}-\d{2}_\d{6}\.xls$/', $file)) {
            return $this->response->setStatusCode(404)->setBody('File not found');
        }

        $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'book-demo' . DIRECTORY_SEPARATOR . $file;
        if (!is_file($path)) {
            return $this->response->setStatusCode(404)->setBody('File not found');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $file . '"')
            ->setHeader('Cache-Control', 'private, max-age=0')
            ->setBody(file_get_contents($path));
    }

    protected function build_demo_notification_html(array $s, string $downloadUrl = '', string $downloadName = '')
    {
        $e = static function ($v) {
            return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        };
        $dateLine = $e($s['submitted'] ?? date('d M Y, h:i A'));
        $rows = [
            'Full name' => $s['name'] ?? '',
            'Phone' => $s['phone'] ?? '',
            'Email' => $s['email'] ?? '',
            'Website' => ($s['website'] ?? '') !== '' ? $s['website'] : '—',
            'Country' => $s['country'] ?? '',
            'Demo for' => $s['products'] ?? '',
            'Reason' => $s['reason'] ?? '',
            'Event' => $s['event'] ?? 'GITEX Global 2026',
            'Submitted' => $s['submitted'] ?? date('d M Y, h:i A'),
            'Request ID' => '#' . (int) ($s['id'] ?? 0),
        ];

        $detailHtml = '';
        foreach ($rows as $label => $value) {
            $detailHtml .= '<tr>
              <td style="padding:12px 14px;border-bottom:1px solid #d9ebe1;color:#0f3d2e;font-weight:700;width:150px;background:#f4faf7;font-size:13px;">' . $e($label) . '</td>
              <td style="padding:12px 14px;border-bottom:1px solid #d9ebe1;color:#1a4335;font-size:14px;font-weight:600;">' . $e($value) . '</td>
            </tr>';
        }

        $downloadBtn = '';
        if ($downloadUrl !== '') {
            $label = $downloadName !== '' ? $downloadName : 'Download Excel';
            $downloadBtn = '<tr><td style="padding:0 28px 26px;" align="center">
    <a href="' . $e($downloadUrl) . '" style="display:inline-block;background:#0E7C4A;color:#ffffff;text-decoration:none;font-weight:800;padding:13px 22px;border-radius:12px;font-size:14px;">Download Excel — ' . $e($label) . '</a>
    <div style="margin-top:10px;font-size:12px;color:#5f7f70;">Dated Excel file with all demo requests</div>
  </td></tr>';
        }

        return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;padding:0;background:#e8f2ec;font-family:Segoe UI,Roboto,Helvetica,Arial,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#e8f2ec;padding:28px 12px;">
<tr><td align="center">
<table role="presentation" width="640" cellpadding="0" cellspacing="0" style="max-width:640px;width:100%;background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #cfe3d7;box-shadow:0 10px 30px rgba(15,61,46,.08);">
  <tr><td style="background:linear-gradient(135deg,#0c3226 0%,#0f3d2e 48%,#0E7C4A 100%);padding:26px 28px;color:#ffffff;">
    <div style="font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:#9ee4bc;font-weight:800;">GITEX Global 2026</div>
    <div style="font-size:24px;font-weight:800;margin-top:8px;line-height:1.25;">New Book Demo Request</div>
    <div style="font-size:13px;color:#d5eee3;margin-top:8px;">Hall 44 · Stand H44-B20 · Ignite Pakistan Pavilion</div>
    <div style="display:inline-block;margin-top:14px;padding:6px 12px;border-radius:999px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);font-size:12px;font-weight:700;color:#eafff3;">Submitted ' . $dateLine . '</div>
  </td></tr>
  <tr><td style="padding:22px 28px 10px;color:#3f6a58;font-size:14px;line-height:1.55;">
    A visitor submitted a demo request on the public GITEX form. Submitter details are below. Download the dated Excel file for the full list.
  </td></tr>
  <tr><td style="padding:8px 28px 22px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #d5e5db;border-radius:14px;overflow:hidden;border-collapse:collapse;">
      ' . $detailHtml . '
    </table>
  </td></tr>
  ' . $downloadBtn . '
  <tr><td style="padding:16px 28px;background:#f4faf7;border-top:1px solid #d5e5db;color:#5f7f70;font-size:12px;line-height:1.5;" align="center">
    <a href="https://www.dright.net" style="color:#0E7C4A;text-decoration:none;font-weight:800;font-size:14px;">D-RIGHT Technologies</a>
  </td></tr>
</table>
</td></tr></table>
</body></html>';
    }

    protected function send_demo_notification(array $submission)
    {
        try {
            $toRaw = defined('BOOK_DEMO_NOTIFY_EMAIL') && BOOK_DEMO_NOTIFY_EMAIL !== ''
                ? BOOK_DEMO_NOTIFY_EMAIL
                : 'jawadsajid56@yahoo.com,erumburhan@gmail.com,burhanansari1@gmail.com';
            $to = array_values(array_filter(array_map('trim', preg_split('/[,;]+/', (string) $toRaw) ?: [])));
            if ($to === []) {
                $to = ['jawadsajid56@yahoo.com', 'erumburhan@gmail.com', 'burhanansari1@gmail.com'];
            }

            $allRows = $this->export_rows_normalized([]);
            $excel = $this->build_demo_excel_xml(
                $allRows,
                'Exported ' . date('d M Y, h:i A') . ' · New submission #' . (int) ($submission['id'] ?? 0)
            );

            $publicDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'book-demo';
            if (!is_dir($publicDir)) {
                @mkdir($publicDir, 0755, true);
            }
            $dated = date('Y-m-d_His');
            $attachName = 'book-demo-requests-' . $dated . '.xls';
            $publicFile = $publicDir . DIRECTORY_SEPARATOR . $attachName;
            if (@file_put_contents($publicFile, $excel) === false) {
                log_message('error', 'Book demo email: could not write Excel file');
                return false;
            }

            $downloadUrl = rtrim($this->data['path'] ?? PATH, '/') . '/book-demo-file/' . rawurlencode($attachName);

            $subject = 'New GITEX Demo — ' . ($submission['name'] ?? 'Visitor')
                . ' · ' . ($submission['country'] ?? '')
                . ' · ' . date('d M Y');

            $email = Services::email();
            $email->clear(true);
            $email->setFrom(
                config('Email')->fromEmail ?: 'info@dright.net',
                config('Email')->fromName ?: 'D-RIGHT Technologies'
            );
            $email->setTo($to);
            $email->setReplyTo(
                (string) ($submission['email'] ?? 'info@dright.net'),
                (string) ($submission['name'] ?? 'Demo Visitor')
            );
            $email->setSubject($subject);
            $email->setMailType('html');
            $email->setMessage($this->build_demo_notification_html($submission, $downloadUrl, $attachName));
            $email->setAltMessage(
                "New Book Demo Request\n"
                . 'Name: ' . ($submission['name'] ?? '') . "\n"
                . 'Phone: ' . ($submission['phone'] ?? '') . "\n"
                . 'Email: ' . ($submission['email'] ?? '') . "\n"
                . 'Country: ' . ($submission['country'] ?? '') . "\n"
                . 'Demo for: ' . ($submission['products'] ?? '') . "\n"
                . 'Reason: ' . ($submission['reason'] ?? '') . "\n"
                . 'Submitted: ' . ($submission['submitted'] ?? '') . "\n"
                . 'Download Excel: ' . $downloadUrl . "\n"
            );
            $email->attach($publicFile, 'attachment', $attachName, 'application/vnd.ms-excel');

            $ok = @$email->send(false);
            if (!$ok) {
                log_message('error', 'Book demo email debugger: ' . $email->printDebugger(['headers', 'subject']));
            }
            return (bool) $ok;
        } catch (\Throwable $e) {
            log_message('error', 'Book demo email failed: ' . $e->getMessage());
            return false;
        }
    }

    public function export_excel()
    {
        $system = new SystemUser();
        if (!$system->checkAccessKey('book_demo_list')) {
            return $this->response->setStatusCode(403)->setBody('Access denied');
        }

        $filters = $this->export_filters();
        $rows = $this->export_rows_normalized($filters);
        $filename = 'book-demo-requests-' . date('Ymd-His') . '.xls';

        $filterBits = [];
        if (!empty($filters['keyword'])) $filterBits[] = 'Search: ' . $filters['keyword'];
        if (!empty($filters['country'])) $filterBits[] = 'Country: ' . $filters['country'];
        if (!empty($filters['from'])) $filterBits[] = 'From: ' . $filters['from'];
        if (!empty($filters['to'])) $filterBits[] = 'To: ' . $filters['to'];
        $filterLine = $filterBits ? implode('  |  ', $filterBits) : 'All requests';

        $xml = $this->build_demo_excel_xml($rows, $filterLine);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($xml);
    }

    public function export_pdf()
    {
        $system = new SystemUser();
        if (!$system->checkAccessKey('book_demo_list')) {
            return $this->response->setStatusCode(403)->setBody('Access denied');
        }

        $filters = $this->export_filters();
        $data = $this->data;
        $data['rows'] = $this->export_rows_normalized($filters);
        $data['filters'] = $filters;
        $data['generated'] = date('d M Y, h:i A');
        $data['total'] = count($data['rows']);

        return view('book_demo/admin/export_pdf', $data);
    }
}

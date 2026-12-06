<?php

namespace App\Models;

use CodeIgniter\Model;

class BookDemoModel extends Model
{
    protected $requestsTable = 'book_demo_requests';
    protected $linkTable = 'book_demo_link';

    public function requestsTable()
    {
        return $this->requestsTable;
    }

    public function escape_like($value)
    {
        $db = \Config\Database::connect();
        return $db->escapeLikeString((string) $value);
    }

    public function escape_str($value)
    {
        $db = \Config\Database::connect();
        return $db->escapeString((string) $value);
    }

    public function get_active_link()
    {
        $Crud = new Crud();
        $rows = $Crud->ExecuteSQL(
            'SELECT * FROM `' . $this->linkTable . '` WHERE `Archive` = 0 AND `Status` = \'active\' ORDER BY `UID` DESC LIMIT 1'
        );
        return (is_array($rows) && isset($rows[0])) ? $rows[0] : [];
    }

    public function get_link_by_token($token)
    {
        $token = trim((string) $token);
        if ($token === '' || strlen($token) < 16 || strlen($token) > 64) {
            return [];
        }
        if (!preg_match('/^[a-zA-Z0-9]+$/', $token)) {
            return [];
        }

        $Crud = new Crud();
        return $Crud->SingleRecord($this->linkTable, [
            'Token' => $token,
            'Status' => 'active',
            'Archive' => 0,
        ]);
    }

    /** Fixed permanent public token — never regenerates. */
    public function permanent_token()
    {
        return 'gd26a7f3c9e1b84d2f6a0c5e8b1937d4e6f2a1c0b9';
    }

    public function ensure_active_link()
    {
        $link = $this->get_active_link();
        if (!empty($link['Token'])) {
            return $link;
        }

        // Create once with the fixed permanent token (no later rotation)
        $Crud = new Crud();
        $title = 'GITEX Global 2026';
        $token = $this->permanent_token();
        $existing = $Crud->SingleRecord($this->linkTable, ['Token' => $token]);
        if (!empty($existing['UID'])) {
            $Crud->UpdateRecord($this->linkTable, [
                'Status' => 'active',
                'Archive' => 0,
                'SystemUpdatedDate' => date('Y-m-d H:i:s'),
            ], ['UID' => (int) $existing['UID']]);
            return $this->get_active_link();
        }

        $id = $Crud->AddRecord($this->linkTable, [
            'Title' => $title,
            'Token' => $token,
            'Status' => 'active',
            'Archive' => 0,
        ]);

        return [
            'UID' => $id,
            'Token' => $token,
            'Title' => $title,
            'Status' => 'active',
        ];
    }

    public function save_request(array $data)
    {
        $Crud = new Crud();
        return $Crud->AddRecord($this->requestsTable, $data);
    }

    /**
     * Find an active (non-archived) request by email and/or phone digits.
     * Returns ['email' => bool, 'phone' => bool] for which fields already exist.
     */
    public function find_duplicate($email, $phone)
    {
        $Crud = new Crud();
        $out = ['email' => false, 'phone' => false];

        $email = strtolower(trim((string) $email));
        $phoneDigits = preg_replace('/\D+/', '', (string) $phone);

        if ($email !== '') {
            $SQL = 'SELECT `UID` FROM `' . $this->requestsTable . '`
                    WHERE `Archive` = 0 AND LOWER(`Email`) = \'' . $this->escape_str($email) . '\'
                    LIMIT 1';
            $rows = $Crud->ExecuteSQL($SQL);
            $out['email'] = !empty($rows[0]['UID']);
        }

        if ($phoneDigits !== '') {
            $tail = substr($phoneDigits, -10);
            $SQL = 'SELECT `UID`, `Phone` FROM `' . $this->requestsTable . '`
                    WHERE `Archive` = 0
                      AND (
                        REPLACE(REPLACE(REPLACE(`Phone`, \'+\', \'\'), \' \', \'\'), \'-\', \'\') LIKE \'%' . $this->escape_str($tail) . '\'
                        OR `Phone` = \'' . $this->escape_str(trim((string) $phone)) . '\'
                      )
                    LIMIT 30';
            $rows = $Crud->ExecuteSQL($SQL);
            if (is_array($rows)) {
                foreach ($rows as $r) {
                    $existing = preg_replace('/\D+/', '', (string) ($r['Phone'] ?? ''));
                    if ($existing !== '' && $existing === $phoneDigits) {
                        $out['phone'] = true;
                        break;
                    }
                }
            }
        }

        return $out;
    }

    protected function build_list_sql($filters = [])
    {
        $SQL = 'SELECT * FROM `' . $this->requestsTable . '` WHERE `Archive` = 0';

        $keyword = isset($filters['keyword']) ? trim((string) $filters['keyword']) : '';
        $country = isset($filters['country']) ? trim((string) $filters['country']) : '';
        $from = isset($filters['from']) ? trim((string) $filters['from']) : '';
        $to = isset($filters['to']) ? trim((string) $filters['to']) : '';

        if ($keyword !== '') {
            $kw = $this->escape_like($keyword);
            $SQL .= ' AND (`FullName` LIKE \'%' . $kw . '%\' ESCAPE \'!\' OR `Email` LIKE \'%' . $kw . '%\' ESCAPE \'!\' OR `Phone` LIKE \'%' . $kw . '%\' ESCAPE \'!\' OR `DemoProducts` LIKE \'%' . $kw . '%\' ESCAPE \'!\' OR `Country` LIKE \'%' . $kw . '%\' ESCAPE \'!\')';
        }
        if ($country !== '') {
            $SQL .= ' AND `Country` = \'' . $this->escape_str($country) . '\'';
        }
        if ($from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $SQL .= ' AND DATE(`SystemDate`) >= \'' . $this->escape_str($from) . '\'';
        }
        if ($to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $SQL .= ' AND DATE(`SystemDate`) <= \'' . $this->escape_str($to) . '\'';
        }

        $SQL .= ' ORDER BY `UID` DESC';
        return $SQL;
    }

    public function get_datatables($filters = [])
    {
        $Crud = new Crud();
        $SQL = $this->build_list_sql($filters);
        if (isset($_POST['length']) && (int) $_POST['length'] !== -1) {
            $SQL .= ' LIMIT ' . (int) $_POST['length'] . ' OFFSET ' . (int) ($_POST['start'] ?? 0);
        }
        return $Crud->ExecuteSQL($SQL);
    }

    public function get_export_rows($filters = [])
    {
        $Crud = new Crud();
        return $Crud->ExecuteSQL($this->build_list_sql($filters));
    }

    public function count_datatables($filters = [])
    {
        $Crud = new Crud();
        $records = $Crud->ExecuteSQL($this->build_list_sql($filters));
        return is_array($records) ? count($records) : 0;
    }

    public function get_stats()
    {
        $Crud = new Crud();
        $total = $Crud->ExecuteSQL(
            'SELECT COUNT(*) AS cnt FROM `' . $this->requestsTable . '` WHERE `Archive` = 0'
        );
        $today = $Crud->ExecuteSQL(
            'SELECT COUNT(*) AS cnt FROM `' . $this->requestsTable . '` WHERE `Archive` = 0 AND DATE(`SystemDate`) = CURDATE()'
        );
        $countries = $Crud->ExecuteSQL(
            'SELECT COUNT(DISTINCT `Country`) AS cnt FROM `' . $this->requestsTable . '` WHERE `Archive` = 0'
        );

        return [
            'total' => isset($total[0]['cnt']) ? (int) $total[0]['cnt'] : 0,
            'today' => isset($today[0]['cnt']) ? (int) $today[0]['cnt'] : 0,
            'countries' => isset($countries[0]['cnt']) ? (int) $countries[0]['cnt'] : 0,
        ];
    }

    public function get_by_uid($uid)
    {
        $Crud = new Crud();
        return $Crud->SingleRecord($this->requestsTable, ['UID' => (int) $uid, 'Archive' => 0]);
    }

    public function soft_delete($uid)
    {
        $Crud = new Crud();
        return $Crud->UpdateRecord($this->requestsTable, ['Archive' => 1], ['UID' => (int) $uid]);
    }
}

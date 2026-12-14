<?php
function url(string $path = ''): string
{
    return rtrim(Flight::request()->base, '/') . $path;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function ar($value): string
{
    return number_format((float) $value, 0, ',', ' ') . ' Ar';
}

function render_table(array $columns, array $rows, array $formats = []): string
{
    if (!$rows) {
        return '<p class="vide">Aucune donnée.</p>';
    }
    $html = '<div class="table-wrap"><table><thead><tr>';
    foreach ($columns as $label) {
        $html .= '<th>' . e($label) . '</th>';
    }
    $html .= '</tr></thead><tbody>';
    foreach ($rows as $row) {
        $html .= '<tr>';
        foreach ($columns as $key => $label) {
            $v = $row[$key] ?? '';
            $f = $formats[$key] ?? null;
            $class = $f ? ' class="num"' : '';
            if ($f === 'ar')       { $v = ar($v); }
            elseif ($f === 'km')   { $v = number_format((float) $v, 1, ',', ' ') . ' km'; }
            elseif ($f === 'pct')  { $v = number_format((float) $v, 2, ',', ' ') . ' %'; }
            $html .= '<td' . $class . '>' . e($v) . '</td>';
        }
        $html .= '</tr>';
    }
    return $html . '</tbody></table></div>';
}

function today(): string
{
    return date('Y-m-d');
}

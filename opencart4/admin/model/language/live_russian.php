<?php
namespace Opencart\Admin\Model\Extension\LiveRussian\Language;

class LiveRussian extends \Opencart\System\Engine\Model {
    public function translateReferenceData(int $language_id): void {
        $data = json_decode(file_get_contents(__DIR__ . '/reference-ru.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($data as $table => $items) {
            foreach ($items as $item) {
                $changes = [];
                foreach ($item['values'] as $field => $value) {
                    $changes[] = '`' . $field . "` = '" . $this->db->escape($value) . "'";
                }
                $label = array_key_exists('name', $item['values']) ? 'name' : 'title';
                $this->db->query('UPDATE `' . DB_PREFIX . $table . '` SET ' . implode(', ', $changes)
                    . " WHERE `language_id` = '" . $language_id . "' AND `" . $label . "` = '" . $this->db->escape($item['english']) . "'");
            }
        }
    }
}

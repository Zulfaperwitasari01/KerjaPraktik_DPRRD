<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_number',
        'classification_code',
        'letter_type',
        'title',
        'letter_date',
        'urgency',
        'attachment',
        'recipient',
        'recipient_address',
        'division',
        'signatory_title',
        'signatory_name',
        'signatory_nip',
        'opening',
        'content',
        'closing',
        'tembusan',
        'kop_type',
        'kop_image_path',
        'status',
        'current_step',
        'total_steps',
        'user_id',
        'archive_id',
        'rejection_notes',
        'approved_at'
    ];

    protected $casts = [
        'letter_date' => 'date',
        'approved_at' => 'datetime',
        'current_step' => 'integer',
        'total_steps' => 'integer'
    ];

    protected $appends = [
        'formatted_content'
    ];

    public function getFormattedContentAttribute(): string
    {
        return self::formatContent($this->content);
    }

    public static function formatContent(?string $content): string
    {
        if (empty($content)) {
            return '';
        }

        // Jika sudah mengandung tag HTML (misal data surat lama), biarkan utuh
        if (preg_match('/<[a-z][\s\S]*>/i', $content)) {
            return $content;
        }

        // Pecah teks polos berdasarkan baris kosong ganda menjadi blok / paragraf
        $blocks = preg_split('/(\r\n|\n|\r){2,}/', trim($content));
        $htmlBlocks = [];

        foreach ($blocks as $block) {
            $lines = preg_split('/(\r\n|\n|\r)/', trim($block));
            
            // Cek apakah blok ini berupa kumpulan baris rincian "Label : Nilai"
            $isKeyValueBlock = count($lines) > 0;
            $kvRows = [];

            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (empty($trimmed)) continue;

                // Mencocokkan format "Kunci : Nilai"
                if (preg_match('/^([^:]{2,45})\s*:\s*(.*)$/u', $trimmed, $matches)) {
                    $kvRows[] = [
                        'key' => trim($matches[1]),
                        'val' => trim($matches[2])
                    ];
                } else {
                    $isKeyValueBlock = false;
                    break;
                }
            }

            if ($isKeyValueBlock && count($kvRows) > 0) {
                $tableHtml = '<table class="letter-inner-table" style="width: 100%; margin: 8px 0; border-collapse: collapse;"><tbody>';
                foreach ($kvRows as $row) {
                    $tableHtml .= '<tr>'
                        . '<td style="width: 140px; font-weight: 600; padding: 4px 0; vertical-align: top;">' . htmlspecialchars($row['key'], ENT_QUOTES, 'UTF-8') . '</td>'
                        . '<td style="width: 20px; padding: 4px 0; vertical-align: top;">:</td>'
                        . '<td style="padding: 4px 0; vertical-align: top;">' . nl2br(htmlspecialchars($row['val'], ENT_QUOTES, 'UTF-8')) . '</td>'
                        . '</tr>';
                }
                $tableHtml .= '</tbody></table>';
                $htmlBlocks[] = $tableHtml;
            } else {
                $htmlBlocks[] = '<p style="margin-bottom: 10px; line-height: 1.6; text-align: justify;">' . nl2br(htmlspecialchars($block, ENT_QUOTES, 'UTF-8')) . '</p>';
            }
        }

        return implode("\n", $htmlBlocks);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function approvals()
    {
        return $this->hasMany(LetterApproval::class)->orderBy('step_order');
    }

    public function currentApproval()
    {
        return $this->hasOne(LetterApproval::class)
            ->where('step_order', $this->current_step);
    }

    public function isFullyApproved(): bool
    {
        return $this->status === 'disetujui' || ($this->approvals->where('status', '!=', 'approved')->count() === 0);
    }
}

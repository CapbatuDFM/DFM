<?php

namespace App\Notifications;

use App\Models\Barang;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Email opsional ke manager dan penjaga saat stok ≤ minimum (UC32). */
class StokMenipis extends Notification
{
    use Queueable;

    public function __construct(public Barang $barang) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Stok menipis: '.$this->barang->nama_barang)
            ->greeting('Halo, '.$notifiable->nama)
            ->line("{$this->barang->nama_barang} tinggal {$this->barang->stok} {$this->barang->satuan}, di bawah/sama dengan stok minimum {$this->barang->stok_minimum}.")
            ->action('Buka inventaris', route('admin.inventaris.index'))
            ->salutation('Renatha Living');
    }
}

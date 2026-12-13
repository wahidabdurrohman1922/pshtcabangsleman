<?php

namespace App\Services;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use IntlCalendar;
use InvalidArgumentException;
use RuntimeException;

class HijriCalendarService
{
    protected string $timezone = 'Asia/Jakarta';

    /**
     * Menghitung prediksi tanggal 1 Muharram.
     * Menggunakan kalender Islamic Umm al-Qura.
     */
    public function firstMuharram(int $hijriYear): DateTimeImmutable
    {
        if ($hijriYear < 1300 || $hijriYear > 1600) {
            throw new InvalidArgumentException(
                'Tahun Hijriah tidak didukung.'
            );
        }

        $calendar = IntlCalendar::createInstance(
            $this->timezone,
            'en_US@calendar=islamic-umalqura'
        );

        if (!$calendar) {
            throw new RuntimeException(
                'Kalender Hijriah tidak tersedia.'
            );
        }

        $calendar->clear();

        $calendar->set(
            IntlCalendar::FIELD_YEAR,
            $hijriYear
        );

        $calendar->set(
            IntlCalendar::FIELD_MONTH,
            0
        );

        $calendar->set(
            IntlCalendar::FIELD_DAY_OF_MONTH,
            1
        );

        $timestamp = $calendar->getTime();

        if ($timestamp === false) {
            throw new RuntimeException(
                'Gagal menghitung tanggal Muharram.'
            );
        }

        return (new DateTimeImmutable(
            '@' . (int) floor($timestamp / 1000)
        ))
            ->setTimezone(new DateTimeZone($this->timezone))
            ->setTime(0, 0);
    }

    /**
     * Menghasilkan tanggal 1 Muharram format Y-m-d.
     */
    public function firstMuharramDate(int $hijriYear): string
    {
        return $this->firstMuharram($hijriYear)->format('Y-m-d');
    }

    /**
     * Mengambil tahun Hijriah dari tanggal tertentu.
     */
    public function hijriYear(DateTimeInterface $date): int
    {
        $calendar = IntlCalendar::createInstance(
            $this->timezone,
            'en_US@calendar=islamic-umalqura'
        );

        if (!$calendar) {
            throw new RuntimeException(
                'Kalender Hijriah tidak tersedia.'
            );
        }

        $calendar->setTime(
            (float) $date->getTimestamp() * 1000
        );

        return $calendar->get(IntlCalendar::FIELD_YEAR);
    }
}

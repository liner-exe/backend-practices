<?php

namespace App\Infrastructure;

use CpChart\Chart\Pie;
use CpChart\Data;
use CpChart\Image;
use GdImage;

final class ChartRenderer
{
    private const WIDTH = 1000;
    private const HEIGHT = 460;
    private const TEAL = ['R' => 23, 'G' => 100, 'B' => 89];
    private const COLORS = [
        self::TEAL,
        ['R' => 56, 'G' => 103, 'B' => 150],
        ['R' => 185, 'G' => 110, 'B' => 50],
    ];
    private const INK = ['R' => 30, 'G' => 48, 'B' => 45];

    private string $font;

    public function __construct(string $root)
    {
        $font = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf';
        $this->font = is_file($font)
            ? $font
            : $root . '/vendor/szymach/c-pchart/resources/fonts/verdana.ttf';
    }

    public function render(string $type, array $stats, string $lang): GdImage
    {
        $data = new Data();
        $image = new Image(self::WIDTH, self::HEIGHT, $data);
        $image->setFontProperties(self::INK + [
            'FontName' => $this->font,
            'FontSize' => 18,
        ]);

        if ($type === 'pie') {
            $this->pie($image, $data, $stats['delivery'], $lang);
        } else {
            $this->timeline($image, $data, $stats['months'], $type, $lang);
        }
        $picture = $image->Picture;
        $watermark = imagecolorallocatealpha($picture, 30, 48, 45, 64);
        imagettftext($picture, 18, 0, 780, 434, $watermark, $this->font, 'Молибог Р. С.');

        return $picture;
    }

    private function timeline(Image $image, Data $data, array $months, string $type, string $lang): void
    {
        $labels = $lang === 'ru'
            ? ['Янв', 'Фев', 'Мар', 'Апр', 'Май', 'Июн']
            : ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        $isBar = $type === 'bar';
        $axisTitles = $lang === 'ru'
            ? ['Заказы, шт.', 'Выручка, руб.']
            : ['Orders', 'Revenue, RUB'];

        $data->addPoints($labels, 'Month');
        $data->setAbscissa('Month');
        $data->addPoints(array_column($months, $isBar ? 'orders' : 'amount'), 'Value');
        $data->setPalette('Value', self::TEAL);
        $image->drawText(38, 38, $axisTitles[$isBar ? 0 : 1], self::INK + ['FontSize' => 19]);
        $image->setGraphArea(132, 72, 945, 350);
        $image->drawScale([
            'Mode' => SCALE_MODE_START0,
            'GridR' => 209,
            'GridG' => 224,
            'GridB' => 218,
            'GridAlpha' => 75,
            'DrawXLines' => false,
        ]);

        if ($isBar) {
            $image->drawBarChart([
                'DisplayValues' => true,
                'Surrounding' => -12,
            ]);
        } else {
            $data->setSerieWeight('Value', 4);
            $image->drawLineChart();
            $image->drawPlotChart(['PlotSize' => 6]);
        }
    }

    private function pie(Image $image, Data $data, array $delivery, string $lang): void
    {
        $labels = $lang === 'ru' ? ['Курьер', 'Самовывоз', 'Почта'] : ['Courier', 'Pickup', 'Post'];
        $data->addPoints($labels, 'Delivery');
        $data->setAbscissa('Delivery');
        $data->addPoints(array_values($delivery), 'Value');
        $pie = new Pie($image, $data);
        $total = array_sum($delivery);
        foreach (array_values($delivery) as $index => $count) {
            $color = self::COLORS[$index];
            $pie->setSliceColor($index, $color);
            $y = 149 + $index * 60;
            $image->drawFilledRectangle(542, $y - 19, 563, $y + 2, $color);
            $percent = $total
                ? number_format($count * 100 / $total, 1, $lang === 'ru' ? ',' : '.', '')
                : '0';
            $label = "{$labels[$index]}   {$count} ({$percent}%)";
            $image->drawText(581, $y, $label, self::INK + ['FontSize' => 20]);
        }

        if ($total > 0) {
            $pie->draw2DPie(300, 218, [
                'Radius' => 156,
                'Border' => true,
                'DataGapAngle' => 2,
            ]);
        }
    }
}

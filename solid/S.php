<?php

/**
 * S — Single Responsibility
 * Завдання: клас нижче і «тягне» дані, і рендерить HTML. Розділи відповідальності: окремо сховище даних та рендерер.
 * Координатор має лише збирати їх докупи.
 *
 * Є клас репозиторію (наприклад, UserReportRepository) і окремий рендерер (UserReportHtmlRenderer).
 * «Координатор» (контролер/сервіс) не знає деталей ані БД, ані HTML.
 * Вивід лишається тим самим (<ul><li>1: Denys</li></ul>).
 */

class UserReportRepository
{
    public function get(): array
    {
        return [
            ['id' => 1, 'name' => 'Denys'],
            ['id' => 2, 'name' => 'Anna'],
            ['id' => 3, 'name' => 'Olena'],
        ];
    }
}


class UserReportHtmlRenderer
{
    public function render(array $rows): string
    {
        $html = "<ul>\n";
        foreach ($rows as $r) {
            $html .= "<li>{$r['id']}: {$r['name']}</li>\n";
        }
        $html .= "</ul>\n";
        return $html;
    }
}


class UserReportExporter
{
    private UserReportRepository $repository;
    private UserReportHtmlRenderer $renderer;

    public function __construct(UserReportRepository $repository, UserReportHtmlRenderer $renderer)
    {
        $this->repository = $repository;
        $this->renderer = $renderer;
    }

    public function export(): string
    {
        $rows = $this->repository->get();
        return $this->renderer->render($rows);
    }
}

$report = new UserReportExporter(
    new UserReportRepository(),
    new UserReportHtmlRenderer()
);

echo $report->export();



//class UserReport
//{
//    public function getData(): array
//    {
//        // Уявні дані з БД
//        return [['id' => 1, 'name' => 'Denys']];
//    }
//
//    public function renderHtml(array $rows): string
//    {
//        $html = '<ul>';
//        foreach ($rows as $r) {
//            $html .= "<li>{$r['id']}: {$r['name']}</li>";
//        }
//        return $html . '</ul>';
//    }
//
//    public function exportHtml(): string
//    {
//        return $this->renderHtml($this->getData());
//    }
//}

//echo (new UserReport())->exportHtml();

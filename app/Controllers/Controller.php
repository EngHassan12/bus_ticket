<?php
// Controller-ka aabaha ah: kuwa kale way ka dhaxlaan
class Controller
{
    protected function view(string $name, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../Views/layout/header.php';
        require __DIR__ . "/../Views/$name.php";
        require __DIR__ . '/../Views/layout/footer.php';
    }
}

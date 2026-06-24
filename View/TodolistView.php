<?php

namespace View {

    use Helper\InputHelper;
    use Service\TodolistService;

    class TodolistView {

        public TodolistService $todolistService;

        function __construct(TodolistService $todolistService)
        {
            $this->todolistService = $todolistService;
        }

        function showTodolist():void {

            while (true) {
                $this->todolistService->showTodolist();

                echo "MENU" . PHP_EOL;
                echo "1. Tambah Todo" . PHP_EOL;
                echo "2. Hapus Todo" . PHP_EOL;
                echo "x. Keluar" . PHP_EOL;

                $pilihan = InputHelper::input('pilih');

                if ($pilihan == "1") {
                    $this->addTodolist();
                } else if ($pilihan == "2") {
                    $this->removeTodolist();
                } else if ($pilihan == "x") {
                    // keluar
                    break;
                } else {
                    echo "Pilihan tidak dimengerti" . PHP_EOL;
                };
            }

            echo "Sampai jumpa lagi" . PHP_EOL;

        }

        function addTodolist():void {

            echo "MENAMBAH TODO" . PHP_EOL;

            $todo = InputHelper::input('Todo (x untuk batal) ');

            if ($todo == "x") {
                echo "Batal Menambah Todo" . PHP_EOL;
            } else {
                $this->todolistService->addTodolist($todo);
            }

        }

        function removeTodolist(): void {

            echo "MENGHAPUS TODO" . PHP_EOL;

            $pilihan = InputHelper::input('Nomor (x untuk batalkan)');

            if ($pilihan == "x") {
                echo "Batal Menghapus Todo" . PHP_EOL;
            } else {
                $this->todolistService->removeTodolist($pilihan);
                
            }
        }   
    }

}
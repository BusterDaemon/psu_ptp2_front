<?php

namespace Busterd\GoidaFront\RngStrings;

class GetRandomText
{
    private array $addStrings = [
        "Отправить добровольца",
        "Отправиться на СВО",
        "Создать добровольца",
        "Послать подкрепления",
        "Подписать контракт",
        "Отправить друга на фронт",
        "Переобуть либераху",
        "Стать патриотом",
        "Встать на защиту Родины",
        "Стать другом на час",
        "Стать фурри другом на час",
        "Поездка в Крым бесплатно",
        "Записаться на СВО",
        "Пойти на СВО"
    ];
    private array $deleteStrings = [
        "Ликвидировать",
        "Удалить объект",
        "Вычеркнуть",
        "Заштриховать",
        "Выбросить на мусорку",
        "Совершить звонок Путину"
    ];
    private array $homeStrings = [
        "На главную",
        "Вернуться на Родину",
        "Домой",
        "Услышать зов",
    ];

    public function GetRandomAddText(): string
    {
        return $this->addStrings[rand(0, count($this->addStrings) - 1)];
    }

    public function GetRandomDeleteText(): string
    {
        return $this->deleteStrings[rand(0, count($this->deleteStrings) - 1)];
    }

    public function GetRandomHomeText(): string
    {
        return $this->homeStrings[rand(0, count($this->homeStrings) - 1)];
    }
}
<?php

// Meal クラス：食事の名前と価格を持つ
class Meal {
    private $name;
    private $price;

    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

    public function getName() {
        return $this->name;
    }

    public function getPrice() {
        return $this->price;
    }
}

// Order クラス：注文されたMealの配列を管理
class Order {
    private $meals = [];

    public function addMeal($meal) {
        $this->meals[] = $meal;
    }

    public function getTotalPrice() {
        $total = 0;
        foreach ($this->meals as $meal) {
            $total += $meal->getPrice();
        }
        return $total;
    }

    public function listMeals() {
        foreach ($this->meals as $meal) {
            echo "- " . $meal->getName() . ": ¥" . $meal->getPrice() . "\n";
        }
    }
}

// Customer クラス：顧客名と注文を保持
class Customer {
    private $name;
    private $order;

    public function __construct($name, $order) {
        $this->name = $name;
        $this->order = $order;
    }

    public function placeOrder() {
        echo "【" . $this->name . "さんの注文】\n";
        $this->order->listMeals();
        echo "合計金額: ¥" . $this->order->getTotalPrice() . "\n";
    }
}

// ---------- 出力確認用コード ----------

// 食事を作成
$meal1 = new Meal("ハンバーグ", 800);
$meal2 = new Meal("カレー", 700);
$meal3 = new Meal("サラダ", 300);

// 注文に食事を追加
$order = new Order();
$order->addMeal($meal1);
$order->addMeal($meal2);
$order->addMeal($meal3);

// 顧客を作成し、注文を確定
$customer = new Customer("山田", $order);
$customer->placeOrder();

?>


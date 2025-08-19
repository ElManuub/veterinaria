<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;

class CircularList
{
    private $head;
    private $tail;

    public function __construct()
    {
        $this->head = null;
        $this->tail = null;
    }

    
    protected function append($data)
    {
        $newNode = new Node();
        $newNode->setData($data);

        if ($this->head === null) {
            $this->head = $newNode;
            $this->tail = $newNode;
            $newNode->setNext($this->head);
        } else {
            $this->tail->setNext($newNode);
            $this->tail = $newNode;
            $this->tail->setNext($this->head); 
        }
    }

    public function getProducts()
    {
        $productController = new ProductController();
        $products = [];
        if ($this->head === null) {
            return $products;
        }

        $current = $this->head;
        do {
            $products[] = $current->getData();
            $current = $current->getNext();
        } while ($current !== $this->head);

        return $products;
    }

    public function fillList()
    {
        $userId = Auth::id();

        $orderController = new OrderController();
        $productController = new ProductController();

        $categories = $orderController->getBoughtCategories($userId);
        
        foreach ($categories as $categoryId) {
            $products = $productController->getProductByCategory($categoryId);
            $acumulator = 0;
            foreach ($products as $product){
                $acumulator ++;
                if ($acumulator <= 5){
                    $this->append($product);
                }
            }
        }
    }
}

class Node
{
    protected $data;
    protected $next;

    public function __construct()
    {
        $this->data = null;
        $this->next = null;
    }

    public function setData($data)
    {
        $this->data = $data;
    }
    public function setNext($next)
    {
        $this->next = $next;
    }

    public function getData()
    {
        return $this->data;
    }

    public function getNext()
    {
        return $this->next;
    }

}
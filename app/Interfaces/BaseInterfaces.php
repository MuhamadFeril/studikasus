<?php

abstract class BaseInterfaces
{
    abstract public function getAll();
    abstract public function getById($id);
    abstract public function create(array $data);
    abstract public function update($id, array $data);
    abstract public function delete($id);
}
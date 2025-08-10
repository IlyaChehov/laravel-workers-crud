<?php

namespace App\Http\Filters;



use Illuminate\Database\Eloquent\Builder;

class WorkerFilter
{

    private array $params = [];

    const FIRST_NAME = 'first_name';
    const LAST_NAME = 'last_name';
    const PROFESSION = 'profession';
    const EMAIL = 'email';
    const AGE_FROM = 'ageFrom';
    const AGE_TO = 'ageTo';
    const IS_MARRIED = 'is_married';

    /**
     * @param  array  $params
     */
    public function __construct(array $params)
    {
        $this->params = $params;
    }

    private function getCallbacks(): array
    {
        return [
            self::FIRST_NAME => 'firstName',
            self::LAST_NAME  => 'lastName',
            self::PROFESSION => 'profession',
            self::EMAIL      => 'email',
            self::AGE_FROM   => 'ageFrom',
            self::AGE_TO     => 'ageTo',
            self::IS_MARRIED => 'isMarried',
        ];
    }

    public function applyFilter(Builder $builder)
    {
        foreach ($this->getCallbacks() as $key => $callback) {
            if (isset($this->params[$key])) {
                $this->$callback($builder, $this->params[$key]);
            }
        }
    }

    public function firstName(Builder $builder, $value)
    {
        $builder->where('first_name', 'like', "%{$value}%");
    }

    public function lastName(Builder $builder, $value)
    {
        $builder->where('last_name', 'like', "%{$value}%");
    }

    public function profession(Builder $builder, $value)
    {
        $builder->where('profession', 'like', "%{$value}%");
    }

    public function email(Builder $builder, $value)
    {
        $builder->where('email', 'like', "%{$value}%");
    }

    public function ageFrom(Builder $builder, $value)
    {
        $builder->where('age', '>', $value);
    }

    public function ageTo(Builder $builder, $value)
    {
        $builder->where('age', '<', $value);
    }

    public function isMarried(Builder $builder, $value)
    {
        $builder->where('is_married', '=', true);
    }
}
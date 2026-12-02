[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![Pest-php](https://img.shields.io/badge/Tests-Passed-019733)
![License](https://img.shields.io/badge/License-MIT-777)

# ValueObject

Uma base leve e flexível para criar **Value Objects** em PHP. Este pacote
oferece uma interface minimalista e uma classe abstrata extensível para
construir value objects semânticos que incentivam imutabilidade, com validação
opcional e um padrão de fábrica limpo.

## ✨ Recursos

- **Construtores nomeados**: cada value object define suas próprias fábricas
  tipadas (ex.: `fromString()`, `fromInt()`), garantindo segurança de tipos e
  suporte de IDE.

- **Imutabilidade**: usa propriedades `readonly` (PHP 8.2+) para garantir que o
  value object não seja modificado após a criação.

- **Validação opcional**: `isValid()` — o desenvolvedor decide quando e como
  validar o valor subjacente.

- **Comparação semântica**: `equals(ValueObjectInterface $other)` — compara via
  representação `toArray()`, garantindo igualdade estrutural com segurança de
  tipos.

- **Acesso consistente ao valor**: `value()` — retorna o valor primitivo ou
  estruturado subjacente.

- **Suporte a hash**: `hash()` — hash determinístico baseado em `toArray()`
  para uso como chave de array ou em coleções.

- **Serialização universal**: `toArray()` — retorna representação em array,
  compatível com JSON, XML e outros formatos.

- **Detecção de mudanças**: `diff(ValueObjectInterface $other)` — mostra o que
  mudou entre dois value objects.

- **Representação em string**: `toString()` e `__toString()` — todo value object
  pode ser convertido com segurança para string.

- **Minimalista e extensível**: a interface permanece pequena e expressiva,
  enquanto as classes concretas definem sua própria semântica e fábricas.

---

## 🔍 Como as comparações funcionam

`equals()` e `diff()` comparam value objects usando sua representação
`toArray()`.

Isso garante:
- **Igualdade estrutural completa**: não apenas o valor bruto, mas toda a
  representação semântica;
- **Segurança de tipos**: `equals()` exige a mesma classe via `instanceof static`;
- **Comportamento consistente**: hash, JSON, XML e comparações usam a mesma
  estrutura de array.

`equals`, `diff` e `__toString` são finais: a semântica de valor não é
sobrescrita; customizações acontecem em `toArray()` e `toString()`.

```php
$email1 = Email::fromString('user@example.com');
$email2 = Email::fromString('USER@EXAMPLE.COM');

// Ambos normalizam para a mesma representação toArray()
$email1->toArray(); // ['email' => 'user@example.com', 'user' => 'user', 'domain' => 'example.com']
$email2->toArray(); // ['email' => 'user@example.com', 'user' => 'user', 'domain' => 'example.com']

$email1->equals($email2); // true
```

O método `hash()` também usa `toArray()`, garantindo consistência quando
value objects são usados como chaves de array ou em coleções.

---

## 📦 Instalação

Instale via Composer:

```bash
composer require stougeiro/valueobject
```

## 🚀 Uso

### Definindo um Value Object

```php
use STDW\ValueObject\ValueObjectAbstract;

final class Email extends ValueObjectAbstract
{
    private function __construct(private readonly string $email) {}

    public static function fromString(string $email): static
    {
        $instance = new self(strtolower(trim($email)));

        if ( ! $instance->isValid()) {
            throw new \InvalidArgumentException("Invalid email: {$email}");
        }

        return $instance;
    }

    public function value(): string
    {
        return $this->email;
    }

    public function isValid(): bool
    {
        return filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function user(): string
    {
        return explode('@', $this->email)[0];
    }

    public function domain(): string
    {
        return explode('@', $this->email)[1];
    }

    public function toString(): string
    {
        return $this->email;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'user' => $this->user(),
            'domain' => $this->domain(),
        ];
    }
}
```

### Criando instâncias

Construtores nomeados são definidos por você, com segurança de tipos:

```php
$email = Email::fromString('User@Example.com');

$email->value();              // "user@example.com"
$email->toString();           // "user@example.com"
(string) $email;              // "user@example.com"
```

### Comparação

```php
$a = Email::fromString('user@example.com');
$b = Email::fromString('USER@EXAMPLE.COM');
$c = Email::fromString('other@example.com');

$a->equals($b);       // true  — mesmos valores após normalização
$a->equals($c);       // false — valores diferentes
```

### Serialização

```php
// Array
$email->toArray();
// ['email' => 'user@example.com', 'user' => 'user', 'domain' => 'example.com']

// JSON
json_encode($email->toArray());
// '{"email":"user@example.com","user":"user","domain":"example.com"}'

// Como chave de array
$emails = [$email->hash() => $email];
```

### Detecção de mudanças

```php
$current = Email::fromString('user@example.com');
$updated = Email::fromString('new@domain.com');

$current->diff($updated);
// ['email' => 'new@domain.com', 'user' => 'new', 'domain' => 'domain.com']

// Vazio quando não há mudanças
$current->diff(Email::fromString('user@example.com'));
// []
```

`diff()` reporta as mudanças necessárias para transformar o value object atual
no outro: chaves alteradas e adicionadas carregam o valor do outro; chaves
presentes aqui e ausentes no outro são reportadas como `null` (remoção).

### Acessores específicos do domínio

Defina seus próprios métodos semânticos:

```php
$email = Email::fromString('user@example.com');

$email->user();               // "user"
$email->domain();             // "example.com"
```

---

## 🧠 Por quê?

Value Objects são um bloco fundamental em domain-driven design e arquitetura
limpa. Eles encapsulam significado, impõem estrutura e evitam obsessão por
primitivos — garantindo que valores carreguem comportamento e validação em vez
de flutuar soltos pelo sistema.

Este pacote visa oferecer uma base simples, expressiva e discreta para construir
seus próprios Value Objects sem boilerplate desnecessário.

---

## 🤝 Contribuições

Contribuições são bem-vindas.
Sinta-se à vontade para abrir issues ou enviar pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)

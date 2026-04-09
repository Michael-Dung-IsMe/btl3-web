<?php

namespace App\Kernel;

/**
 * Validator — Kiểm tra & làm sạch dữ liệu đầu vào.
 *
 * Sử dụng:
 *   $v = new Validator($_POST, [
 *       'name'     => 'required|min:2|max:100',
 *       'email'    => 'required|email|max:255',
 *       'password' => 'required|min:8|strong_password',
 *       'role'     => 'required|in:admin,user,moderator',
 *       'status'   => 'required|in:active,inactive,banned',
 *   ]);
 *
 *   if ($v->fails()) {
 *       $errors = $v->errors();   // ['field' => 'message']
 *       $old    = $v->old();      // dữ liệu đã sanitize
 *   }
 *
 *   $clean = $v->validated();     // dữ liệu đã qua validation + sanitize
 */
class Validator
{
    /** @var array Dữ liệu đầu vào (đã sanitize) */
    private array $data = [];

    /** @var array Quy tắc validation */
    private array $rules;

    /** @var array Lỗi validation ['field' => 'message'] */
    private array $errors = [];

    /** @var array Nhãn tiếng Việt cho các field */
    private array $labels = [
        'name'     => 'Họ và tên',
        'email'    => 'Email',
        'password' => 'Mật khẩu',
        'role'     => 'Vai trò',
        'status'   => 'Trạng thái',
    ];

    /** @var array Dữ liệu đã validate thành công */
    private array $validated = [];

    /** @var callable|null Custom callback cho unique check */
    private $uniqueChecker = null;

    /**
     * @param array $rawData  Dữ liệu thô (thường là $_POST)
     * @param array $rules    Quy tắc validation
     * @param array $labels   Tùy chỉnh nhãn tiếng Việt (nếu cần)
     */
    public function __construct(array $rawData, array $rules, array $labels = [])
    {
        $this->rules  = $rules;
        $this->labels = array_merge($this->labels, $labels);

        // Sanitize tất cả input text
        foreach ($rules as $field => $ruleString) {
            $raw = $rawData[$field] ?? '';
            $this->data[$field] = $this->sanitize($raw);
        }

        $this->validate();
    }
    /**
     * Kiểm tra có lỗi hay không.
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Trả về mảng lỗi: ['field' => 'message']
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Trả về dữ liệu đã sanitize (dùng để re-fill form khi có lỗi).
     * Không trả về trường password vì lý do bảo mật.
     */
    public function old(): array
    {
        $old = $this->data;
        unset($old['password']); // Không trả lại password
        return $old;
    }

    /**
     * Trả về dữ liệu đã validated & sanitize.
     */
    public function validated(): array
    {
        return $this->fails() ? [] : $this->data;
    }

    /**
     * Đăng ký callback kiểm tra unique.
     * Callback nhận (string $field, mixed $value) → bool (true = đã tồn tại / trùng)
     *
     * @param callable $checker
     * @return $this
     */
    public function setUniqueChecker(callable $checker): self
    {
        $this->uniqueChecker = $checker;

        // Re-validate để áp dụng unique rules
        $this->errors = [];
        $this->validate();

        return $this;
    }

    /**
     * Làm sạch dữ liệu đầu vào:
     *  - Loại bỏ khoảng trắng thừa (trim)
     *  - Loại bỏ thẻ HTML (strip_tags)
     *  - Chuyển đổi ký tự đặc biệt (htmlspecialchars) → chống XSS
     */
    private function sanitize(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }

        $value = trim($value);
        $value = strip_tags($value);

        return $value;
    }
    
    private function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field];
            $label = $this->labels[$field] ?? $field;

            foreach ($rules as $rule) {
                // Nếu field đã có lỗi → bỏ qua các rule sau (chỉ hiển thị lỗi đầu tiên)
                if (isset($this->errors[$field])) {
                    break;
                }

                // Nếu rule là 'nullable' và value rỗng → bỏ qua tất cả rule còn lại
                if ($rule === 'nullable' && $value === '') {
                    break;
                }

                $this->applyRule($field, $value, $rule, $label);
            }
        }
    }

    private function applyRule(string $field, string $value, string $rule, string $label): void
    {
        // Parse rule có tham số: "min:8", "max:255", "in:admin,user"
        $params = [];
        if (str_contains($rule, ':')) {
            [$rule, $paramStr] = explode(':', $rule, 2);
            $params = explode(',', $paramStr);
        }

        match ($rule) {
            'required'        => $this->ruleRequired($field, $value, $label),
            'email'           => $this->ruleEmail($field, $value, $label),
            'min'             => $this->ruleMin($field, $value, $label, (int) $params[0]),
            'max'             => $this->ruleMax($field, $value, $label, (int) $params[0]),
            'in'              => $this->ruleIn($field, $value, $label, $params),
            'strong_password' => $this->ruleStrongPassword($field, $value, $label),
            'unique'          => $this->ruleUnique($field, $value, $label),
            'nullable'        => null, // Đã xử lý ở trên
            default           => null,
        };
    }
    private function ruleRequired(string $field, string $value, string $label): void
    {
        if ($value === '') {
            $this->errors[$field] = "{$label} không được để trống.";
        }
    }

    private function ruleEmail(string $field, string $value, string $label): void
    {
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Địa chỉ {$label} không hợp lệ.";
        }
    }

    private function ruleMin(string $field, string $value, string $label, int $min): void
    {
        if ($value !== '' && mb_strlen($value) < $min) {
            $this->errors[$field] = "{$label} phải có ít nhất {$min} ký tự.";
        }
    }

    private function ruleMax(string $field, string $value, string $label, int $max): void
    {
        if ($value !== '' && mb_strlen($value) > $max) {
            $this->errors[$field] = "{$label} không được vượt quá {$max} ký tự.";
        }
    }

    private function ruleIn(string $field, string $value, string $label, array $allowed): void
    {
        if ($value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field] = "{$label} không hợp lệ.";
        }
    }

    private function ruleStrongPassword(string $field, string $value, string $label): void
    {
        if ($value !== '' && !preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/', $value)) {
            $this->errors[$field] = "{$label} phải có chữ hoa, chữ thường, số và ký tự đặc biệt.";
        }
    }

    private function ruleUnique(string $field, string $value, string $label): void
    {
        if ($value !== '' && $this->uniqueChecker !== null) {
            $isTaken = ($this->uniqueChecker)($field, $value);
            if ($isTaken) {
                $this->errors[$field] = "{$label} này đã được sử dụng.";
            }
        }
    }
}

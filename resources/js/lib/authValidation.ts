export type PasswordRequirements = {
    minLength: number;
    needsMixedCase: boolean;
    needsNumber: boolean;
    needsSymbol: boolean;
};

export type PasswordStrengthLevel = 0 | 1 | 2 | 3;

export type PasswordCriterion = { label: string; met: boolean };

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const DEFAULT_MIN_LENGTH = 8;

export function parsePasswordRules(rules: string): PasswordRequirements {
    const minLengthMatch = rules.match(/minlength:\s*(\d+)/);

    return {
        minLength: minLengthMatch
            ? Number(minLengthMatch[1])
            : DEFAULT_MIN_LENGTH,
        needsMixedCase: rules.includes('required: upper'),
        needsNumber: rules.includes('required: digit'),
        needsSymbol: rules.includes('required: special'),
    };
}

export function validateName(value: string): string | null {
    return value.trim() === '' ? 'Please tell us your name.' : null;
}

export function validateEmail(value: string): string | null {
    return EMAIL_PATTERN.test(value.trim()) ? null : 'Please check your email.';
}

export function validateRequiredPassword(value: string): string | null {
    return value === '' ? 'Please enter your password.' : null;
}

export function passwordCriteria(
    value: string,
    requirements: PasswordRequirements,
): PasswordCriterion[] {
    const criteria: PasswordCriterion[] = [
        {
            label: `At least ${requirements.minLength} characters`,
            met: value.length >= requirements.minLength,
        },
    ];

    if (requirements.needsMixedCase) {
        criteria.push({
            label: 'Upper and lower case letters',
            met: /[a-z]/.test(value) && /[A-Z]/.test(value),
        });
    }

    if (requirements.needsNumber) {
        criteria.push({ label: 'A number', met: /\d/.test(value) });
    }

    if (requirements.needsSymbol) {
        criteria.push({
            label: 'A symbol',
            met: /[^A-Za-z0-9]/.test(value),
        });
    }

    return criteria;
}

export function passwordStrength(
    value: string,
    requirements: PasswordRequirements,
): PasswordStrengthLevel {
    if (value === '') {
        return 0;
    }

    const criteria = passwordCriteria(value, requirements);
    const metCount = criteria.filter((criterion) => criterion.met).length;

    if (metCount === criteria.length) {
        return 3;
    }

    return metCount > 1 || criteria[0].met ? 2 : 1;
}

export function validateNewPassword(
    value: string,
    requirements: PasswordRequirements,
): string | null {
    if (value === '') {
        return 'Please choose a password.';
    }

    return passwordStrength(value, requirements) === 3
        ? null
        : 'Please follow the password hints below.';
}

export function validatePasswordConfirmation(
    value: string,
    password: string,
): string | null {
    return value === password && value !== ''
        ? null
        : 'The two passwords need to match.';
}

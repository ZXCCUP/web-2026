// Задание 1
function isPrimeNumber(data) {
    if (typeof data !== 'number' && !Array.isArray(data)) {
        console.error('Ошибка: параметр должен быть числом или массивом');
        return;
    }
    
    function isPrime(num) {
        if (typeof num !== 'number' || isNaN(num)) {
            throw new Error('Элемент не является числом');
        }
        if (num <= 1) return false;
        if (num === 2) return true;
        if (num % 2 === 0) return false;
        
        for (let i = 3; i <= Math.sqrt(num); i += 2) {
            if (num % i === 0) return false;
        }
        return true;
    }
    
    if (typeof data === 'number') {
        try {
            const result = isPrime(data);
            console.log(`${data} ${result ? 'простое число' : 'не простое число'}`);
        } catch (e) {
            console.error('Ошибка: переданное значение не является числом');
        }
    }
    else if (Array.isArray(data)) {
        const primes = [];
        const nonPrimes = [];
        
        for (let i = 0; i < data.length; i++) {
            try {
                if (isPrime(data[i])) {
                    primes.push(data[i]);
                } else {
                    nonPrimes.push(data[i]);
                }
            } catch (e) {
                console.error(`Ошибка: элемент "${data[i]}" не является числом`);
                return;
            }
        }
        
        if (primes.length > 0 && nonPrimes.length > 0) {
            console.log(`${primes.join(', ')} простые числа, ${nonPrimes.join(', ')} не простые числа`);
        } else if (primes.length > 0) {
            console.log(`${primes.join(', ')} простые числа`);
        } else if (nonPrimes.length > 0) {
            console.log(`${nonPrimes.join(', ')} не простые числа`);
        }
    }
}

// Задание 2
function countVowels(str) {
    if (typeof str !== 'string') {
        console.error('Ошибка: параметр должен быть строкой');
        return 0;
    }
    
    const vowels = new Set(['а', 'е', 'ё', 'и', 'о', 'у', 'ы', 'э', 'ю', 'я',
                            'А', 'Е', 'Ё', 'И', 'О', 'У', 'Ы', 'Э', 'Ю', 'Я']);
    let count = 0;
    const foundVowels = [];
    
    for (let char of str) {
        if (vowels.has(char)) {
            count++;
            foundVowels.push(char.toLowerCase());
        }
    }
    
    console.log(`${count} (${foundVowels.join(', ')})`);
    return count;
}

// Задание 3
function uniqueElements(arr) {
    if (!Array.isArray(arr)) {
        console.error('Ошибка: параметр должен быть массивом');
        return {};
    }
    
    const result = {};
    
    for (let element of arr) {
        const key = String(element);
        result[key] = (result[key] || 0) + 1;
    }
    
    console.log(result);
    return result;
}

// Задание 4
function mergeObjects(obj1, obj2) {
    if (typeof obj1 !== 'object' || typeof obj2 !== 'object' || 
        obj1 === null || obj2 === null) {
        console.error('Ошибка: оба параметра должны быть объектами');
        return {};
    }
    
    const result = { ...obj1, ...obj2 };
    console.log(result);
    return result;
}

// Задание 5
function getUserNames(users) {
    if (!Array.isArray(users)) {
        console.error('Ошибка: параметр должен быть массивом');
        return [];
    }
    
    const result = users.map(user => user.name);
    console.log(result);
    return result;
}

// Задание 6
function mapObject(obj, callback) {
    if (typeof obj !== 'object' || obj === null || typeof callback !== 'function') {
        console.error('Ошибка: первый параметр должен быть объектом, второй - функцией');
        return {};
    }
    
    const result = {};
    
    for (let key in obj) {
        if (obj.hasOwnProperty(key)) {
            result[key] = callback(obj[key]);
        }
    }
    
    console.log(result);
    return result;
}

// Задание 7
function generatePassword(length) {
    if (typeof length !== 'number' || length < 6) {
        console.error('Ошибка: длина пароля должна быть числом не менее 6');
        return '';
    }
    
    const lower = 'abcdefghijklmnopqrstuvwxyz';
    const upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    const digits = '0123456789';
    const special = '!@#$%^&*()_+-=[]{}|;:,.<>?';
    
    let password = '';
    
    password += lower[Math.floor(Math.random() * lower.length)];
    password += upper[Math.floor(Math.random() * upper.length)];
    password += digits[Math.floor(Math.random() * digits.length)];
    password += special[Math.floor(Math.random() * special.length)];
    
    const all = lower + upper + digits + special;
    
    for (let i = password.length; i < length; i++) {
        password += all[Math.floor(Math.random() * all.length)];
    }
    
    password = password.split('').sort(() => Math.random() - 0.5).join('');
    
    console.log(password);
    return password;
}

// Задание 8
function processNumbers(numbers) {
    if (!Array.isArray(numbers)) {
        console.error('Ошибка: параметр должен быть массивом');
        return [];
    }
    
    const mapped = numbers.map(x => x * 3);
    console.log('Результат после map:', mapped);
    
    const filtered = mapped.filter(x => x > 10);
    console.log('Результат после filter:', filtered);
    
    return filtered;
}

//ВЫЗОВ ФУНКЦИЙ

// Задание 1
console.log('Задание 1');
isPrimeNumber(3);
isPrimeNumber(4);
isPrimeNumber([3, 4, 5, 7, 10]);

// Задание 2
console.log('\n Задание 2  ');
countVowels('Привет, мир!');
countVowels('ВСем здравствуйте');

// Задание 3
console.log('\n Задание 3');
uniqueElements(['привет', 'hello', 1, '1']);
uniqueElements(['a', 'b', 'a', 'c', 'b', 'b']);

// Задание 4
console.log('\n Задание 4');
mergeObjects({ a: 1, b: 2 }, { b: 3, c: 4 });
mergeObjects({ name: 'John', age: 25 }, { age: 30, city: 'Moscow' });

// Задание 5
console.log('\n Задание 5');
const users = [
    { id: 1, name: 'Alice' },
    { id: 2, name: 'Bob' },
    { id: 3, name: 'Charlie' }
];
getUserNames(users);

// Задание 6
console.log('\n Задание 6');
const nums = { a: 1, b: 2, c: 3 };
mapObject(nums, x => x * 2);
mapObject({ x: 10, y: 20 }, v => v + 5);

// Задание 7
console.log('\n Задание 7 ');
generatePassword(8);
generatePassword(12);
generatePassword(16);

// Задание 8
console.log('\n Задание 8 ');
const numbers = [2, 5, 8, 10, 3];
processNumbers(numbers);
const numbers2 = [1, 4, 7, 9, 12];
processNumbers(numbers2);
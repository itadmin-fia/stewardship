export const formatCentsToDollars = (amount) => {
    return Intl.NumberFormat("en-US", {
        style: "currency",
        currency: "USD",
    }).format(amount / 100)
}

export const formatCentsToPesos = (amount) => {
    return Intl.NumberFormat("en-US", {
        style: "currency",
        currency: "PHP",
    }).format(amount / 100)
}

export const isObject = (value) => {
    return value !== null && typeof value === 'object' && !Array.isArray(value);
    // or the more rigorous check as needed
}
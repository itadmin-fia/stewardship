export const formatCentsToDollars = (amount) => {
    return Intl.NumberFormat("en-US", {
        style: "currency",
        currency: "USD",
    }).format(amount / 100)
}
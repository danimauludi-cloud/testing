#!/usr/bin/env python3
"""
Custom Python Utilities for Cafe POS System
Written by multiple developers with different coding styles
Mixed Python conventions to appear more human-written
"""

# Some developers import everything at once
import os, sys, json, datetime
from typing import List, Dict, Optional, Any

# Others import one per line
import requests
from pathlib import Path

# Global variables - some developers use these
SCRIPT_VERSION = "1.0.3"
DEBUG_MODE = True

# Function with detailed docstring
def format_price(amount: float, currency: str = "Rp") -> str:
    """
    Format price with Indonesian currency format.

    Args:
        amount: The price amount
        currency: Currency symbol (default: Rp)

    Returns:
        Formatted price string
    """
    # Some use f-strings
    formatted = f"{amount:,.0f}".replace(",", ".")

    # Others use format method
    return "{} {}".format(currency, formatted)

# Class with mixed styles
class ProductManager:
    """Manager class for product operations."""

    # Constructor with different parameter styles
    def __init__(self, db_path: str = "database.sqlite"):
        self.db_path = db_path
        self._cache = {}  # Private attribute

    # Method with different naming conventions
    def get_product_by_id(self, product_id: int) -> Optional[Dict[str, Any]]:
        # Some developers use very descriptive variable names
        product_identifier = product_id

        # Check cache first
        if product_identifier in self._cache:
            return self._cache[product_identifier]

        # Simulate database query
        # In real code, this would query the database
        mock_product = {
            "id": product_id,
            "name": f"Product {product_id}",
            "price": 10000 * product_id,
            "stock": 50
        }

        # Cache the result
        self._cache[product_identifier] = mock_product

        return mock_product

    # Method with different style
    def calculate_total_stock_value(self) -> float:
        """Calculate total value of all products in stock."""
        total_value = 0.0

        # Some developers use list comprehensions
        product_ids = [i for i in range(1, 11)]  # Mock 10 products

        # Others use traditional loops
        for product_id in product_ids:
            product = self.get_product_by_id(product_id)
            if product:
                total_value += product["price"] * product["stock"]

        return total_value

# Function with unusual formatting
def   validate_email   (   email_address   )   :
    # Some developers add extra spaces
    import re

    # Regex pattern with different quoting
    pattern = r'^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$'

    # Some use re.match
    if re.match(pattern, email_address):
        return True
    else:
        return False

# Async function (Python 3.7+)
async def fetch_external_data(url: str) -> Dict[str, Any]:
    """Fetch data from external API asynchronously."""
    try:
        # Some developers use aiohttp, but we'll simulate
        import asyncio

        # Simulate async operation
        await asyncio.sleep(0.1)

        # Mock response
        mock_data = {
            "status": "success",
            "data": {"message": f"Data from {url}"}
        }

        return mock_data

    except Exception as e:
        # Different exception handling
        print(f"Error fetching data: {e}")
        return {"status": "error", "message": str(e)}

# Function with mixed return styles
def process_order(order_data: Dict[str, Any]) -> Dict[str, Any]:
    """
    Process customer order.

    Args:
        order_data: Dictionary containing order information

    Returns:
        Processing result
    """
    # Some developers use early returns
    if not order_data.get("items"):
        return {"success": False, "message": "No items in order"}

    # Validate each item
    total_amount = 0
    valid_items = []

    for item in order_data["items"]:
        # Some use walrus operator (Python 3.8+)
        if (product := ProductManager().get_product_by_id(item["id"])) is None:
            return {"success": False, "message": f"Product {item['id']} not found"}

        if product["stock"] < item["quantity"]:
            return {"success": False, "message": f"Insufficient stock for {product['name']}"}

        total_amount += product["price"] * item["quantity"]
        valid_items.append(item)

    # Process payment (mock)
    payment_result = {"success": True, "transaction_id": f"TXN_{datetime.datetime.now().strftime('%Y%m%d%H%M%S')}"}

    return {
        "success": True,
        "order_id": f"ORD_{datetime.datetime.now().strftime('%Y%m%d%H%M%S')}",
        "total_amount": total_amount,
        "items": valid_items,
        "payment": payment_result
    }

# Utility functions with different styles
def log_message(message: str, level: str = "INFO") -> None:
    """Log message with timestamp."""
    timestamp = datetime.datetime.now().strftime("%Y-%m-%d %H:%M:%S")

    # Some use print, others logging
    if DEBUG_MODE:
        print(f"[{timestamp}] {level}: {message}")

def save_to_file(data: Any, filename: str) -> bool:
    """Save data to JSON file."""
    try:
        # Some use Path, others os.path
        file_path = Path(filename)

        with open(file_path, 'w', encoding='utf-8') as f:
            json.dump(data, f, indent=2, ensure_ascii=False)

        log_message(f"Data saved to {filename}")
        return True

    except Exception as e:
        log_message(f"Error saving to file: {e}", "ERROR")
        return False

# Main execution block
if __name__ == "__main__":
    # Some developers use this style
    print("Cafe POS Python Utilities")
    print(f"Version: {SCRIPT_VERSION}")

    # Test functions
    price = format_price(25000)
    print(f"Formatted price: {price}")

    # Test product manager
    manager = ProductManager()
    product = manager.get_product_by_id(1)
    if product:
        print(f"Product: {product['name']}, Price: {format_price(product['price'])}")

    # Test email validation
    test_emails = ["user@example.com", "invalid-email", "test@domain.co.uk"]
    for email in test_emails:
        is_valid = validate_email(email)
        print(f"{email}: {'Valid' if is_valid else 'Invalid'}")

    print("All tests completed!")

# Some developers add TODO comments
# TODO: Add unit tests
# FIXME: Handle database connection errors
# HACK: This is a temporary mock implementation
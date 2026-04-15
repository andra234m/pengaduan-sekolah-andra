"""
Antrian Bot - Web Queue Automation with reCAPTCHA v2 Support
Compatible with: Windows PC & Android (Termux)
"""

import json
import time
import random
import sys
import os
from datetime import datetime

try:
    from selenium import webdriver
    from selenium.webdriver.common.by import By
    from selenium.webdriver.support.ui import WebDriverWait
    from selenium.webdriver.support import expected_conditions as EC
    from selenium.webdriver.chrome.options import Options
    from selenium.webdriver.chrome.service import Service
    from selenium.common.exceptions import (
        TimeoutException, 
        NoSuchElementException,
        ElementClickInterceptedException,
        StaleElementReferenceException
    )
except ImportError:
    print("ERROR: Selenium not installed. Run: pip install selenium")
    sys.exit(1)

from logger_util import AntrianLogger
from captcha_solver import CaptchaSolver, get_recaptcha_site_key


class AntrianBot:
    def __init__(self, config_path="config.json"):
        self.config = self._load_config(config_path)
        self.logger = AntrianLogger()
        self.captcha_solver = CaptchaSolver(self.config.get("captcha_service", {}))
        self.driver = None
        self.settings = self.config.get("settings", {})
        
    def _load_config(self, config_path):
        """Load configuration from JSON file"""
        try:
            with open(config_path, "r", encoding="utf-8") as f:
                return json.load(f)
        except FileNotFoundError:
            print(f"ERROR: Config file not found: {config_path}")
            sys.exit(1)
        except json.JSONDecodeError as e:
            print(f"ERROR: Invalid JSON in config: {e}")
            sys.exit(1)
    
    def _random_delay(self, min_sec=None, max_sec=None):
        """Human-like random delay to avoid detection"""
        min_sec = min_sec or self.settings.get("random_delay_min", 2)
        max_sec = max_sec or self.settings.get("random_delay_max", 5)
        delay = random.uniform(min_sec, max_sec)
        self.logger.debug(f"Waiting {delay:.1f} seconds...")
        time.sleep(delay)
    
    def _init_driver(self):
        """Initialize Chrome/Chromium WebDriver"""
        options = Options()
        
        if self.settings.get("headless", False):
            options.add_argument("--headless")
        
        # Anti-detection options
        options.add_argument("--disable-blink-features=AutomationControlled")
        options.add_argument("--disable-infobars")
        options.add_argument("--start-maximized")
        options.add_argument("--disable-extensions")
        options.add_argument("--no-sandbox")
        options.add_argument("--disable-dev-shm-usage")
        options.add_argument("--disable-gpu")
        
        # User agent
        options.add_argument("user-agent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36")
        
        # Experimental options
        options.add_experimental_option("excludeSwitches", ["enable-automation"])
        options.add_experimental_option("useAutomationExtension", False)
        
        try:
            self.driver = webdriver.Chrome(options=options)
            # Execute CDP commands to prevent detection
            self.driver.execute_cdp_cmd("Page.addScriptToEvaluateOnNewDocument", {
                "source": """
                Object.defineProperty(navigator, 'webdriver', {
                    get: () => undefined
                })
                """
            })
            self.driver.implicitly_wait(10)
            self.logger.info("WebDriver initialized successfully")
        except Exception as e:
            self.logger.error(f"Failed to initialize WebDriver: {e}")
            self.logger.info("Make sure ChromeDriver is installed and in PATH")
            sys.exit(1)
    
    def _wait_for_element(self, by, value, timeout=None, clickable=False):
        """Wait for element with retry"""
        timeout = timeout or self.settings.get("timeout", 30)
        try:
            if clickable:
                element = WebDriverWait(self.driver, timeout).until(
                    EC.element_to_be_clickable((by, value))
                )
            else:
                element = WebDriverWait(self.driver, timeout).until(
                    EC.presence_of_element_located((by, value))
                )
            return element
        except TimeoutException:
            return None
    
    def _safe_click(self, element, retries=3):
        """Safe click with retry mechanism"""
        for i in range(retries):
            try:
                element.click()
                return True
            except (ElementClickInterceptedException, StaleElementReferenceException):
                self._random_delay(0.5, 1)
                try:
                    self.driver.execute_script("arguments[0].click();", element)
                    return True
                except:
                    continue
        return False
    
    def _check_banned(self):
        """Check if user got banned/blocked"""
        page_source = self.driver.page_source.lower()
        ban_indicators = ["banned", "blocked", "too many requests", "rate limit", "silakan tunggu"]
        for indicator in ban_indicators:
            if indicator in page_source:
                return True
        return False
    
    def _check_logged_out(self):
        """Check if session expired/logged out"""
        current_url = self.driver.current_url.lower()
        if "login" in current_url or "auth" in current_url:
            return True
        return False
    
    def login(self, username, password):
        """Login to the website with captcha handling"""
        self.logger.info(f"Attempting login for: {username}")
        
        try:
            # Navigate to login page
            self.driver.get(self.config["target_url"])
            self._random_delay()
            
            # Wait for login form
            # NOTE: Update these selectors based on actual website
            username_field = self._wait_for_element(By.CSS_SELECTOR, "input[name='username'], input[name='email'], input[type='email'], #username, #email")
            password_field = self._wait_for_element(By.CSS_SELECTOR, "input[name='password'], input[type='password'], #password")
            
            if not username_field or not password_field:
                self.logger.error("Login form not found")
                return False
            
            # Clear and fill credentials with human-like typing
            username_field.clear()
            for char in username:
                username_field.send_keys(char)
                time.sleep(random.uniform(0.05, 0.15))
            
            self._random_delay(0.5, 1)
            
            password_field.clear()
            for char in password:
                password_field.send_keys(char)
                time.sleep(random.uniform(0.05, 0.15))
            
            self._random_delay()
            
            # Handle reCAPTCHA if present
            site_key = get_recaptcha_site_key(self.driver)
            if site_key:
                self.logger.info("reCAPTCHA detected on login page")
                token = self.captcha_solver.solve_recaptcha_v2(
                    site_key, 
                    self.driver.current_url, 
                    self.logger
                )
                if not token:
                    self.logger.error("Failed to solve captcha")
                    return False
            
            # Click login button
            # NOTE: Update selector based on actual website
            login_btn = self._wait_for_element(
                By.CSS_SELECTOR, 
                "button[type='submit'], input[type='submit'], .btn-login, #login-btn",
                clickable=True
            )
            
            if login_btn:
                self._safe_click(login_btn)
                self._random_delay(3, 5)
            else:
                self.logger.error("Login button not found")
                return False
            
            # Verify login success
            if self._check_logged_out():
                self.logger.error("Login failed - still on login page")
                return False
            
            self.logger.info("Login successful!")
            return True
            
        except Exception as e:
            self.logger.error(f"Login error: {str(e)}")
            return False
    
    def navigate_to_antrian(self):
        """Navigate to antrian/queue menu"""
        self.logger.info("Navigating to antrian menu...")
        
        try:
            self._random_delay()
            
            # NOTE: Update selector based on actual website menu
            antrian_menu = self._wait_for_element(
                By.XPATH,
                "//a[contains(text(), 'Antrian')] | //a[contains(@href, 'antrian')] | //button[contains(text(), 'Antrian')]",
                clickable=True
            )
            
            if antrian_menu:
                self._safe_click(antrian_menu)
                self._random_delay()
                self.logger.info("Navigated to antrian page")
                return True
            else:
                self.logger.error("Antrian menu not found")
                return False
                
        except Exception as e:
            self.logger.error(f"Navigation error: {str(e)}")
            return False
    
    def select_location(self, location_value, location_name):
        """Select queue location"""
        self.logger.info(f"Selecting location: {location_name}")
        
        try:
            self._random_delay()
            
            # Try different selector strategies
            # NOTE: Update based on actual website structure
            selectors = [
                f"//option[@value='{location_value}']",
                f"//select/option[contains(text(), '{location_name}')]",
                f"//div[contains(@class, 'location')]//input[@value='{location_value}']",
                f"//label[contains(text(), '{location_name}')]",
                f"//button[contains(text(), '{location_name}')]",
                f"//div[contains(text(), '{location_name}')]"
            ]
            
            for selector in selectors:
                try:
                    element = self._wait_for_element(By.XPATH, selector, timeout=5, clickable=True)
                    if element:
                        # If it's a select dropdown
                        if element.tag_name == "option":
                            from selenium.webdriver.support.ui import Select
                            select_element = element.find_element(By.XPATH, "..")
                            Select(select_element).select_by_value(location_value)
                        else:
                            self._safe_click(element)
                        
                        self._random_delay()
                        self.logger.info(f"Location selected: {location_name}")
                        return True
                except:
                    continue
            
            self.logger.error(f"Location not found: {location_name}")
            return False
            
        except Exception as e:
            self.logger.error(f"Location selection error: {str(e)}")
            return False
    
    def click_submit(self):
        """Click submit button"""
        self.logger.info("Clicking submit...")
        
        try:
            self._random_delay()
            
            submit_btn = self._wait_for_element(
                By.CSS_SELECTOR,
                "button[type='submit'], input[type='submit'], .btn-submit, #submit-btn, .btn-primary",
                clickable=True
            )
            
            if submit_btn:
                self._safe_click(submit_btn)
                self._random_delay()
                return True
            else:
                self.logger.error("Submit button not found")
                return False
                
        except Exception as e:
            self.logger.error(f"Submit error: {str(e)}")
            return False
    
    def select_time_slot(self, preferred_time):
        """Select time slot for queue"""
        self.logger.info(f"Selecting time slot (preferred: {preferred_time})...")
        
        try:
            self._random_delay()
            
            # Try to find time slots
            # NOTE: Update selectors based on actual website
            time_slots = self.driver.find_elements(
                By.CSS_SELECTOR, 
                ".time-slot, .jam-antrian, input[name='time'], button[data-time], .slot-available"
            )
            
            if not time_slots:
                time_slots = self.driver.find_elements(
                    By.XPATH,
                    "//button[contains(@class, 'time')] | //div[contains(@class, 'slot')] | //label[contains(@class, 'time')]"
                )
            
            if not time_slots:
                self.logger.warning("No time slots found, looking for alternatives...")
                # Try radio buttons or select dropdown
                time_select = self._wait_for_element(By.CSS_SELECTOR, "select[name*='time'], select[name*='jam']", timeout=5)
                if time_select:
                    from selenium.webdriver.support.ui import Select
                    Select(time_select).select_by_index(1)  # Select first available
                    return True
            
            # Find preferred time or first available
            selected = False
            for slot in time_slots:
                slot_text = slot.text or slot.get_attribute("value") or slot.get_attribute("data-time") or ""
                
                # Check if slot matches preferred time
                if preferred_time in slot_text:
                    if self._safe_click(slot):
                        self.logger.info(f"Selected preferred time: {slot_text}")
                        selected = True
                        break
            
            # If preferred not found, select first available
            if not selected and time_slots:
                for slot in time_slots:
                    if slot.is_enabled():
                        if self._safe_click(slot):
                            slot_text = slot.text or slot.get_attribute("value") or "Unknown"
                            self.logger.info(f"Selected available time: {slot_text}")
                            selected = True
                            break
            
            if selected:
                self._random_delay()
                return True
            else:
                self.logger.error("No available time slots")
                return False
                
        except Exception as e:
            self.logger.error(f"Time selection error: {str(e)}")
            return False
    
    def handle_final_captcha_and_submit(self):
        """Handle final captcha and submit"""
        self.logger.info("Handling final submission...")
        
        try:
            self._random_delay()
            
            # Check for reCAPTCHA
            site_key = get_recaptcha_site_key(self.driver)
            if site_key:
                self.logger.info("reCAPTCHA detected on submission page")
                token = self.captcha_solver.solve_recaptcha_v2(
                    site_key,
                    self.driver.current_url,
                    self.logger
                )
                if not token:
                    self.logger.error("Failed to solve final captcha")
                    return None
            
            # Click final submit
            if not self.click_submit():
                return None
            
            self._random_delay(3, 5)
            
            # Extract queue number from modal/result
            queue_number = self._extract_queue_number()
            return queue_number
            
        except Exception as e:
            self.logger.error(f"Final submission error: {str(e)}")
            return None
    
    def _extract_queue_number(self):
        """Extract queue number from result modal/page"""
        try:
            # NOTE: Update selectors based on actual website modal
            selectors = [
                ".queue-number",
                ".nomor-antrian",
                "#queue-result",
                ".modal-body h2",
                ".modal-body .number",
                "//div[contains(@class, 'modal')]//strong",
                "//div[contains(@class, 'success')]//span"
            ]
            
            for selector in selectors:
                try:
                    if selector.startswith("//"):
                        element = self._wait_for_element(By.XPATH, selector, timeout=5)
                    else:
                        element = self._wait_for_element(By.CSS_SELECTOR, selector, timeout=5)
                    
                    if element and element.text:
                        # Extract number from text
                        import re
                        numbers = re.findall(r'\d+', element.text)
                        if numbers:
                            return numbers[0]
                except:
                    continue
            
            # Fallback: check page source
            import re
            page_source = self.driver.page_source
            patterns = [
                r'nomor[:\s]*(\d+)',
                r'antrian[:\s]*(\d+)',
                r'queue[:\s]*(\d+)',
                r'no[:\s]*(\d+)'
            ]
            for pattern in patterns:
                match = re.search(pattern, page_source, re.IGNORECASE)
                if match:
                    return match.group(1)
            
            return "UNKNOWN"
            
        except Exception as e:
            self.logger.error(f"Queue extraction error: {str(e)}")
            return "UNKNOWN"
    
    def process_registration(self, user, location):
        """Full registration flow for one user-location pair"""
        username = user["username"]
        password = user["password"]
        location_name = location["name"]
        location_value = location["selector_value"]
        preferred_time = location.get("preferred_time", "08:00")
        
        self.logger.info("=" * 60)
        self.logger.info(f"Processing: {username} -> {location_name}")
        self.logger.info("=" * 60)
        
        max_retries = self.settings.get("max_retries", 3)
        retry_delay = self.settings.get("retry_delay", 10)
        
        for attempt in range(max_retries):
            try:
                # Check for ban
                if self._check_banned():
                    ban_wait = self.settings.get("ban_wait_time", 300)
                    self.logger.warning(f"Detected ban! Waiting {ban_wait} seconds...")
                    time.sleep(ban_wait)
                    self._init_driver()
                
                # Step 1: Login
                if not self.login(username, password):
                    raise Exception("Login failed")
                
                # Step 2: Navigate to antrian
                if not self.navigate_to_antrian():
                    raise Exception("Navigation failed")
                
                # Step 3: Select location
                if not self.select_location(location_value, location_name):
                    raise Exception("Location selection failed")
                
                # Step 4: Submit location selection
                if not self.click_submit():
                    raise Exception("Location submit failed")
                
                # Step 5: Select time slot
                if not self.select_time_slot(preferred_time):
                    raise Exception("Time selection failed")
                
                # Step 6: Final captcha and submit
                queue_number = self.handle_final_captcha_and_submit()
                
                if queue_number:
                    self.logger.record_attempt(
                        username, location_name, preferred_time,
                        success=True, queue_number=queue_number
                    )
                    return True
                else:
                    raise Exception("Failed to get queue number")
                    
            except Exception as e:
                self.logger.warning(f"Attempt {attempt + 1}/{max_retries} failed: {str(e)}")
                
                if attempt < max_retries - 1:
                    self.logger.info(f"Retrying in {retry_delay} seconds...")
                    time.sleep(retry_delay)
                    
                    # Refresh driver for retry
                    if self.driver:
                        try:
                            self.driver.delete_all_cookies()
                        except:
                            pass
                else:
                    self.logger.record_attempt(
                        username, location_name, preferred_time,
                        success=False, error=str(e)
                    )
        
        return False
    
    def run(self):
        """Main execution loop"""
        self.logger.info("=" * 60)
        self.logger.info("ANTRIAN BOT STARTED")
        self.logger.info(f"Time: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}")
        self.logger.info("=" * 60)
        
        # Get enabled users and locations
        users = [u for u in self.config.get("users", []) if u.get("enabled", True)]
        locations = [l for l in self.config.get("target_locations", []) if l.get("enabled", True)]
        
        if not users:
            self.logger.error("No enabled users in config")
            return
        
        if not locations:
            self.logger.error("No enabled locations in config")
            return
        
        self.logger.info(f"Users to process: {len(users)}")
        self.logger.info(f"Locations to process: {len(locations)}")
        
        # Initialize driver
        self._init_driver()
        
        try:
            # Process each user-location combination
            for user in users:
                for location in locations:
                    self.process_registration(user, location)
                    self._random_delay(5, 10)  # Delay between registrations
                    
        except KeyboardInterrupt:
            self.logger.warning("Bot stopped by user (Ctrl+C)")
        except Exception as e:
            self.logger.error(f"Unexpected error: {str(e)}")
        finally:
            # Cleanup
            if self.driver:
                self.driver.quit()
            
            # Print summary
            self.logger.print_summary()


def main():
    """Entry point"""
    import argparse
    
    parser = argparse.ArgumentParser(description="Antrian Bot - Web Queue Automation")
    parser.add_argument("-c", "--config", default="config.json", help="Config file path")
    parser.add_argument("--headless", action="store_true", help="Run in headless mode")
    args = parser.parse_args()
    
    bot = AntrianBot(args.config)
    
    if args.headless:
        bot.settings["headless"] = True
    
    bot.run()


if __name__ == "__main__":
    main()
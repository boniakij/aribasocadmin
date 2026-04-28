#!/bin/bash

# Ariba SOC Admin - Enterprise Installer
# Version 2.0
# Author: Boni Yeamin

# --- Configuration ---
LOG_FILE="install.log"
APP_PORT=8000
DB_PORT=3388

# --- Colors ---
RED='\033[0;31m'
GREEN='\033[0;32m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
YELLOW='\033[1;33m'
NC='\033[0m'

# --- Utilities ---

# Spinner Function for Long Processes
spinner() {
    local pid=$1
    local delay=0.1
    local spinstr='|/-\'
    while [ "$(ps a | awk '{print $1}' | grep $pid)" ]; do
        local temp=${spinstr#?}
        printf " [%c]  " "$spinstr"
        local spinstr=$temp${spinstr%"$temp"}
        sleep $delay
        printf "\b\b\b\b\b\b"
    done
    printf "    \b\b\b\b"
}

# Run command with spinner and logging
run_task() {
    local message="$1"
    local command="$2"
    
    echo -n -e "${BLUE}➤ $message...${NC} "
    eval "$command" >> "$LOG_FILE" 2>&1 &
    spinner $!
    
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}[DONE]${NC}"
    else
        echo -e "${RED}[FAILED]${NC}"
        echo -e "${RED}Check $LOG_FILE for details.${NC}"
        # Optional: exit 1
    fi
}

show_banner() {
    clear
    echo -e "${CYAN}============================================================${NC}"
    echo -e "${CYAN}   🚀 Ariba SOC Admin - Enterprise Installation Wizard      ${NC}"
    echo -e "${CYAN}============================================================${NC}"
    echo -e "${BLUE}Author : Boni Yeamin${NC}"
    echo -e "${BLUE}Role   : Cybersecurity Engineer${NC}"
    echo -e "${BLUE}Contact: boniyeamin.cse@gmail.com${NC}"
    echo -e "${CYAN}============================================================${NC}"
    echo ""
    echo "Logs are being saved to: $LOG_FILE"
    echo ""
}

# --- Checks ---
check_requirements() {
    echo -e "${YELLOW}Running Pre-flight Checks...${NC}"
    
    # 1. Check Docker
    if ! command -v docker &> /dev/null; then
        echo -e "${RED}[✘] Docker is NOT installed.${NC}"
        return 1
    fi
    echo -e "${GREEN}[✔] Docker is installed.${NC}"

    # 2. Check Ports
    if lsof -Pi :$APP_PORT -sTCP:LISTEN -t >/dev/null ; then
        echo -e "${RED}[✘] Port $APP_PORT is busy. Please free it up.${NC}"
        return 1
    fi
    echo -e "${GREEN}[✔] Port $APP_PORT is available.${NC}"

    echo ""
}

# --- Actions ---

update_system() {
    run_task "Updating System Packages" "sudo apt-get update -y && sudo apt-get upgrade -y"
    read -p "Press Enter to continue..."
}

setup_docker() {
    echo -e "\n${YELLOW}Setting up Docker Environment...${NC}"
    
    if ! command -v docker &> /dev/null; then
        run_task "Installing Docker" "curl -fsSL https://get.docker.com | sh"
    fi
    
    if ! command -v docker-compose &> /dev/null; then
         run_task "Installing Docker Compose" "sudo curl -L 'https://github.com/docker/compose/releases/download/v2.20.2/docker-compose-$(uname -s)-$(uname -m)' -o /usr/local/bin/docker-compose && sudo chmod +x /usr/local/bin/docker-compose"
    fi
    
    echo -e "${GREEN}[✔] Docker Ready.${NC}"
    read -p "Press Enter to continue..."
}

install_app() {
    echo -e "\n${YELLOW}Initializing Deployment Pipeline...${NC}"
    
    # 1. Config
    if [ ! -f .env ]; then
        echo -e "${BLUE}➤ Configuring Environment...${NC}"
        cp .env.example .env
        # Optional: Sed replacement for custom vars if needed
    fi

    # 2. Infrastructure
    run_task "Building & Starting Containers" "docker-compose up -d --build"

    echo -e "${BLUE}➤ Waiting for Database Initialization (15s)...${NC}"
    sleep 15

    # 3. Application Dependencies
    run_task "Installing Composer Dependencies" "docker-compose exec -T app composer install --no-interaction --prefer-dist"

    # 4. App Key
    run_task "Generating Encryption Key" "docker-compose exec -T app php artisan key:generate"

    # 5. Database
    run_task "Migrating Database Schema" "docker-compose exec -T app php artisan migrate:fresh --seed --force"

    # 6. Frontend
    run_task "Installing Node Dependencies" "docker-compose exec -T app npm install"
    run_task "Building Frontend Assets" "docker-compose exec -T app npm run build"

    # 7. Cleanup
    run_task "Optimizing Application" "docker-compose exec -T app php artisan optimize:clear"

    # Final Success Screen
    echo -e "\n${GREEN}============================================================${NC}"
    echo -e "${GREEN}   ✨ DEPLOYMENT SUCCESSFUL ✨                              ${NC}"
    echo -e "${GREEN}============================================================${NC}"
    echo -e "🔗 App URL : http://localhost:$APP_PORT"
    echo -e "�  Admin   : admin@ariba.soc"
    echo -e "🔑 Password: password"
    echo -e "📄 Logs    : $LOG_FILE"
    echo -e "${GREEN}============================================================${NC}"
    
    echo -e "\n${CYAN}Thank you for choosing Ariba SOC Admin.${NC}"
    echo ""
    read -p "Press Enter to return to menu..."
}

# --- Main Menu ---

# Init Log
echo "Rotated Log: $(date)" > "$LOG_FILE"

while true; do
    show_banner
    check_requirements
    
    echo -e "${YELLOW}Select Operation:${NC}"
    echo "1. ↻ System Update"
    echo "2. 🐳 Install/Repair Docker"
    echo "3. 🚀 Deploy Ariba SOC Admin"
    echo "4. ❌ Exit"
    echo ""
    read -p "Enter Choice [1-4]: " choice

    case $choice in
        1) update_system ;;
        2) setup_docker ;;
        3) install_app ;;
        4) echo -e "\n${BLUE}👋 Goodbye!${NC}"; exit 0 ;;
        *) echo -e "${RED}Invalid selection.${NC}"; sleep 1 ;;
    esac
done

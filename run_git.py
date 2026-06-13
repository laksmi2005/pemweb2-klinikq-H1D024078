import subprocess

try:
    with open('git_log_python.txt', 'w') as f:
        f.write(subprocess.check_output('git log --oneline', shell=True).decode('utf-8'))
except Exception as e:
    with open('git_log_python.txt', 'w') as f:
        f.write("Error: " + str(e))

try:
    with open('git_status_python.txt', 'w') as f:
        f.write(subprocess.check_output('git status', shell=True).decode('utf-8'))
except Exception as e:
    with open('git_status_python.txt', 'w') as f:
        f.write("Error: " + str(e))

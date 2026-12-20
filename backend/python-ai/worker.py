import time

def process_recommendation_queue():
    print("AI Background worker running...")
    while True:
        time.sleep(60)

if __name__ == "__main__":
    process_recommendation_queue()
